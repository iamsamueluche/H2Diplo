<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProfileSyncController extends Controller
{
    /**
     * Pull profiles from remote database (incremental using sync_logs)
     */
    public function pull()
    {
        try {
            $peerUrl = config('sync.peer_url');

            // Get last synced timestamp for this peer
            $lastSyncedAt = DB::table('sync_logs')
                ->where('peer_url', $peerUrl)
                ->max('last_synced_at') ?? now()->subDay()->toDateTimeString();

            // Fetch updated profiles from the remote database
            $remoteProfiles = DB::connection('mysql_remote')
                ->table('profiles')
                ->where('updated_at', '>', $lastSyncedAt)
                ->orWhere('created_at', '>', $lastSyncedAt)
                ->get();

            foreach ($remoteProfiles as $data) {
                $profile = Profile::where('uuid', $data->uuid)->first();

                if ($profile) {
                    $profile->update((array)$data);
                } else {
                    Profile::create((array)$data);
                }

                // Log the sync
                DB::table('sync_logs')->updateOrInsert(
                    ['profile_uuid' => $data->uuid, 'peer_url' => $peerUrl],
                    ['last_synced_at' => now()]
                );
            }

            return response()->json([
                'status' => 'pulled',
                'count' => count($remoteProfiles),
            ]);

        } catch (\Exception $e) {
            Log::error('Pull failed: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Push updated profiles to remote database (incremental using sync_logs)
     */
    public function push()
    {
        try {
            $peerUrl = config('sync.peer_url');

            // Get last synced timestamp for this peer
            $lastSyncedAt = DB::table('sync_logs')
                ->where('peer_url', $peerUrl)
                ->max('last_synced_at') ?? now()->subDay()->toDateTimeString();

            // Only send profiles updated since last sync
            $profiles = Profile::where('updated_at', '>', $lastSyncedAt)
                ->orWhere('created_at', '>', $lastSyncedAt)
                ->get();

            if ($profiles->isEmpty()) {
                return response()->json(['status' => 'nothing to push']);
            }

            // Insert/update directly into remote database
            foreach ($profiles as $profile) {
                $existing = DB::connection('mysql_remote')
                    ->table('profiles')
                    ->where('uuid', $profile->uuid)
                    ->first();

                if ($existing) {
                    DB::connection('mysql_remote')
                        ->table('profiles')
                        ->where('uuid', $profile->uuid)
                        ->update($profile->toArray());
                } else {
                    DB::connection('mysql_remote')
                        ->table('profiles')
                        ->insert($profile->toArray());
                }

                // Log the sync
                DB::table('sync_logs')->updateOrInsert(
                    ['profile_uuid' => $profile->uuid, 'peer_url' => $peerUrl],
                    ['last_synced_at' => now()]
                );
            }

            return response()->json([
                'status' => 'pushed',
                'count' => $profiles->count(),
            ]);

        } catch (\Exception $e) {
            Log::error('Push failed: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Receive profiles from remote peer (alternative, if needed)
     */
    public function sync(Request $request)
    {
        $request->validate([
            'profiles' => 'required|array'
        ]);

        try {
            $peerUrl = $request->header('peer_url') ?? 'unknown';

            foreach ($request->profiles as $data) {
                $profile = Profile::where('uuid', $data['uuid'])->first();
                if ($profile) {
                    $profile->update($data);
                } else {
                    Profile::create($data);
                }

                // Log the sync
                DB::table('sync_logs')->updateOrInsert(
                    ['profile_uuid' => $data['uuid'], 'peer_url' => $peerUrl],
                    ['last_synced_at' => now()]
                );
            }

            return response()->json(['status' => 'ok']);

        } catch (\Exception $e) {
            Log::error('Sync profiles failed: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Return all local profiles
     */
    public function all()
    {
        return response()->json(['profiles' => Profile::all()]);
    }

    /**
     * Return profiles updated since a timestamp (for API compatibility)
     */
    public function updatedSince(Request $request)
    {
        $since = $request->query('since', now()->subDay()->toDateTimeString());

        $profiles = Profile::where('updated_at', '>', $since)
            ->orWhere('created_at', '>', $since)
            ->get();

        return response()->json(['status' => 'ok', 'profiles' => $profiles]);
    }

    /**
     * Reset sync log for troubleshooting
     */
    public function resetSyncLog()
    {
        $peerUrl = config('sync.peer_url');
        DB::table('sync_logs')->where('peer_url', $peerUrl)->delete();

        return response()->json(['status' => 'sync_logs_cleared']);
    }
}
