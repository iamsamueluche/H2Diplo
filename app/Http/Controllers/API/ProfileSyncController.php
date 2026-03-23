<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\HTTP;
use DB;

class ProfileSyncController extends Controller
{
    // Send only unsynced or recently updated profiles
    // public function fetch(Request $request)
    // {
    //     $since = $request->query('since');

    //     $query = Profile::query();

    //     if ($since) {
    //         // Fetch records updated after last sync OR still unsynced
    //         $query->where(function ($q) use ($since) {
    //             $q->where('updated_at', '>', $since)
    //             ->orWhere('is_synced', false);
    //         });
    //     } else {
    //         // First-time fetch: get all unsynced
    //         $query->where('is_synced', false);
    //     }

    //     $profiles = $query->get();

    //     return response()->json([
    //         'profiles' => $profiles,
    //         'synced_at' => now(),
    //     ]);
    // }

    public function fetch(Request $request)
{
    // Get the 'since' timestamp from the request (or default to 1 day ago)
    $since = $request->query('since', now()->subDay()->toDateTimeString());

    // Fetch profiles that were either created or updated after the 'since' timestamp
    $profiles = Profile::where(function($query) use ($since) {
        $query->where('updated_at', '>', $since)
              ->orWhere('created_at', '>', $since);
    })
    ->orderBy('uuid')  // Order by UUID to ensure consistency
    ->get();

    return response()->json(['status' => 'ok', 'profiles' => $profiles]);
}




 public function pull()
{
    $remoteUrl = config('sync.peer_url');
    // Get the timestamp of the last sync (this will be used for subsequent syncs)
    $lastSyncedAt = DB::table('sync_logs')
                ->where('peer_url', $remoteUrl)
                ->max('last_synced_at') ?? null;

    // Step 1: Fetch updated profiles from the remote server based on last sync time
    $remoteProfiles = Http::get($remoteUrl . '/api/sync/profiles', ['since' => $lastSyncedAt])->json();
    
   dd($remoteProfiles);
    // Step 2: Loop through remote profiles and check for existing profiles locally
    foreach ($remoteProfiles['profiles'] as $data) {
        // Check if the profile exists locally by UUID
        $profile = Profile::where('uuid', $data['uuid'])->first();
        
        if ($profile) {
            // If profile exists locally, update it with the remote data
            $profile->update($data);
        } else {
            // If profile doesn't exist locally, create it
            Profile::create($data);
        }

        // Update or insert sync log with the profile's UUID and the last synced timestamp
        DB::table('sync_logs')->updateOrInsert(
            ['uuid' => $data['uuid'], 'peer_url' => $remoteUrl],
            ['last_synced_at' => now()]
        );
    }

    
    return response()->json([
        'status' => 'pulled',
        'remote_count' => count($remoteProfiles['profiles']),
    ]);
}


}
