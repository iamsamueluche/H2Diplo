<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use DB;
use DataTables;
use Auth;
use App\Models\Activitylog;
use App\Models\Badge_to_profile;
// use App\Badge_to_profile;
use Illuminate\Support\Str;

class PrintController extends Controller
{
   function __construct()
    {
        $this->middleware('permission:onsite-printing', ['only' => ['index']]);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {

            $data = Profile::where('approval', '=', 1)->latest()->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if (!empty($request->get('email'))) {
                        $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                            return Str::contains($row['email'], $request->get('email')) ? true : false;
                        });
                    }

                    if (!empty($request->get('search'))) {
                        $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                            if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                                return true;
                            } else if (Str::contains(Str::lower($row['name']), Str::lower($request->get('search')))) {
                                return true;
                            }

                            return false;
                        });
                    }
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('onsite');
    }

    public function bulk_print(Request $request)
    {

        if ($request->ajax()) {
            $data = Profile::select(DB::raw('count(*) AS number_profiles,organisation'))
                ->where('project_id', '=', session('project_id'))
                ->where('approval', '=', 1)
                ->where('type', '!=', 'VISITOR')
                ->groupBy('organisation')
                ->get();

                // dd($data);
        
            return Datatables::of($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if (!empty($request->get('email'))) {
                        $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                            return Str::contains($row['email'], $request->get('email')) ? true : false;
                        });
                    }

                    if (!empty($request->get('search'))) {
                        $instance->collection = $instance->collection->filter(function ($row) use ($request) {
                            // if (Str::contains(Str::lower($row['email']), Str::lower($request->get('search')))) {
                            //     return true;
                            // } elseif (Str::contains(Str::lower($row['firstname']), Str::lower($request->get('search')))) {
                            //     return true;
                            // } elseif (Str::contains(Str::lower($row['lastname']), Str::lower($request->get('search')))) {
                            //     return true;
                            // }
                            if (Str::contains(Str::lower($row['organisation']), Str::lower($request->get('search')))) {
                                return true;
                            } 
                            // elseif (Str::contains(Str::lower($row['type']), Str::lower($request->get('search')))) {
                            //     return true;
                            // } elseif (Str::contains(Str::lower($row['tracking_code']), Str::lower($request->get('search')))) {
                            //     return true;
                            // }

                            return false;
                        });
                    }
                })
                ->smart(true)
                ->startsWithSearch()
                ->make(true);
        }

        return view('print.bulk');
    }


    public function printBadge(Profile $profile)
    {
        if (Auth::check()) {
        $pd = new Badge_to_profile();
        $pd->badge_id = Auth::user()->id;
        $pd->profile_id = $profile;
        $pd->project_id = 1;
        $pd->user_id = Auth::user()->id;
        $pd->save();
        
        return view('profiles.badge', compact('profile'));
        } else {
            return redirect()->action('HomeController@index');
        }
    }

    public function printBulk($profile)
    {
        $data = DB::table('profiles')
        ->where('project_id', '=', session('project_id'))
        ->where('organisation', '=', $profile)
        ->latest()
        ->get();

        // dd($data);





        return view('print.bulk_print', compact('data'));
    }
    
    public function certify(Request $request)
    {
        $id = $request->search;
        $profile = DB::table('profiles')
        ->where('id', '=', $id)
        ->first();
        // dd($profile);
        if($profile != Null){
           return view('profiles.certificate', compact('profile'));   
        }else{
           return back()->with('error','Invalid Profile'); 
        }
    }

    public function certifybadge(Request $request)
    {
        // Find the profile by tracking_code
        $profile = DB::table('profiles')->where('tracking_code', $request->search)->first();

        if (!$profile) {
            return back()->with('error', 'Invalid Code');
        }

        // Save badge to profile using profile.id (integer)
        $pd = new Badge_to_profile();
        $pd->badge_id = Auth::user()->id;
        $pd->profile_id = $profile->id;   // ✅ use the integer ID, not the tracking_code
        $pd->project_id = 1;
        $pd->user_id = Auth::user()->id;
        $pd->save();

        // Check type
        $check = DB::table('profiles')->select('type')->where('tracking_code', $request->search)->first();

        $nextRecord = null;
        $previousRecord = null;

        if ($check != null) {
            $type = strtoupper($check->type);
            return view('profiles.badge', compact('profile','nextRecord','previousRecord'));
        } else {
            return back()->with('error','Invalid Code'); 
        }
    }

    public function qrprintbadge()
    {
        return view('onsitebadge');
    }
}
