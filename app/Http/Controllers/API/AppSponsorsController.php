<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\AppSponsors;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use DB;

class AppSponsorsController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('app_sponsors')->get();
        return $this->sendResponse($data->toArray(), 'sponsors retrieved successfully.');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $date = date('Y-m-d H:i:s');
        $dat = date('Y-m-d');
        
        function randomPassword(){
            $alphabet = 'abcd34567890efghijklmn3456345678907890opqrstuvwxyzABC34567890DEFGHI34567890JKLMNOP34567890QRSTUV34567890WXYZ1234567890';
            $pass = array();
            $alphaLength = strlen($alphabet) - 1;
            for ($i = 0; $i < 18; $i++) {
                $n = rand(0, $alphaLength);
                $pass[] = $alphabet[$n];
            }
            return implode($pass);
        }
        
        $track = randomPassword();
        
        if($request->file('file_sponsor') !== null){
            $request->validate([
                'file_sponsor' => 'required|mimes:jpg,jpeg,png|max:1024',
            ]);
            
            $file = $request->file_sponsor;
            $extension = 'app_spons_'.$track.'.'.$file->extension();
            $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/appupload/', $extension);
            $size = $file->getSize();
            
            DB::table('app_sponsors')->insert([
                'type_sponsor' => $request->input('type_sponsor'),
                'sponsor_img'=> $extension,
                'created_at'=>$date,
                'updated_at' => $date
            ]);
            
        }
        
        return redirect()->back();
    }
    
    public function getAppSponsorsByType($type)
    {
        $data =   DB::table('app_sponsors')->where('type_sponsor',$type)->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'App Sponsors retrieved successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function show(AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function edit(AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, AppSponsors $appSponsors)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\AppSponsors  $appSponsors
     * @return \Illuminate\Http\Response
     */
    public function destroy(AppSponsors $appSponsors)
    {
        //
    }
}
