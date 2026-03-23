<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProfileSyncService;
use Illuminate\Http\Request;

class ProfileSyncApiController extends Controller
{
    protected $syncService;

    public function __construct(ProfileSyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    public function pull()
    {
        $count = $this->syncService->pull();
        return response()->json([
            'status' => 'success',
            'pulled' => $count
        ]);
    }

    public function push()
    {
        $count = $this->syncService->push();
        return response()->json([
            'status' => 'success',
            'pushed' => $count
        ]);
    }

    public function sync(Request $request)
    {
        $count = $this->syncService->syncIncoming($request->profiles ?? []);
        return response()->json([
            'status' => 'success',
            'synced' => $count
        ]);
    }

    public function updatedSince(Request $request)
    {
        return $this->syncService->updatedSince($request);
    }

    public function all()
    {
        return response()->json([
            'status' => 'success',
            'profiles' => $this->syncService->getAll()
        ]);
    }
}
