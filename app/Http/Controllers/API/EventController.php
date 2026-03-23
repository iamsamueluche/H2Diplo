<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Controllers\API\AppController as AppController;
use Illuminate\Http\Request;
use DB;

class EventController extends AppController
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data =   DB::table('events')->select('id','title','description','time','location','date_event','end_time','image')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Events retrieved successfully.');
        }
    }
    public function otherevents()
    {   
        $dates = date('Y-m-d');
        
        $data =   DB::table('events')->where('date_event','!=',$dates)->select('id','title','description','time','location','date_event','end_time','image')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Other Events retrieved successfully.');
        }
    }
    public function tommorowevents()
    {   
        $dates = date("Y-m-d", strtotime("+1 day"));
        
        $data =   DB::table('events')->where('date_event','=',$dates)->select('id','title','description','time','location','date_event','end_time','image')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Other Events retrieved successfully.');
        }
    }
    public function todayevents()
    {   
        $dates = date('Y-m-d');
        
        $data =   DB::table('events')->where('date_event','=',$dates)->select('id','title','description','time','location','date_event','end_time','image')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Today Events retrieved successfully.');
        }
    }

    public function getEventSpeakers($id)
    {
        $data =   DB::table('speakers')->where('speaker_event',$id)->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Event Speakers retrieved successfully.');
        }
    }
    
    public function getAllSpeakers()
    {
        $data =   DB::table('speakers')->select('id as speaker_id','speaker_name','speaker_event')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Speakers retrieved successfully.');
        }
    }
    public function getOnlySpeakers()
    {
        $data =   DB::table('speakers')->leftJoin('events','speakers.speaker_event','=','events.id')
        ->select('speakers.id as speaker_id','events.id as event_id','speaker_name','title','description','image as event_img','speaker_img as s_img','speaker_company as company','date_event','end_time','time')->get();
        
        if($data->isEmpty()){
            return $this->sendResponse($data->toArray(), 'empty');
        }else{
            return $this->sendResponse($data->toArray(), 'Speakers retrieved successfully.');
        }
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function sendUpdate(Request $request){
        
    }
    
    public function store(Request $request)
    {
        $date = date('Y-m-d h:i:sa');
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
        
        if($request->file('file_event') !== null){
            $request->validate([
                'file_event' => 'required|mimes:jpg,jpeg,png|max:500',
            ]);
            
            $file = $request->file_event;
            $extension = 'app_event_'.$track.'.'.$file->extension();
            $getlocation = $file->move('/home/nigeriaenergysum/public_html/king/appupload/', $extension);
            $size = $file->getSize();
            
            DB::table('events')->insert([
                'title' => $request->input('title'),
                'description' => $request->input('description'),
                'date_event' => $request->input('date_event'),
                'time' => $request->input('time_event'),
                'end_time' => $request->input('end_time'),
                'image'=> $extension,
                'location' => $request->input('location'),
                'created_at'=>$date,
                'updated_at' => $date
            ]);
            
        }
        
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $exhibit2 = DB::table('events')->where('id',$id)->get();
        return view('appview.editevent')->with('events',$exhibit2);
    }
    
    public function showview() {
        $exhibit = DB::table('events')->get();
        $exhibit2 = DB::table('app_sponsors')->get();
        return view('appview.event')->with('events',$exhibit)->with('sponsors',$exhibit2);
    }
    
    public function updateEvents(Request $request)
    {
        $date = date('Y-m-d h:i:sa');
        $id = $request->input('event_id');
        
        $update = DB::table('events') ->where('id', $id)->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'date_event' => $request->input('date_event'),
            'time' => $request->input('time_event'),
            'end_time' => $request->input('end_time'),
            'location' => $request->input('location'),
            'updated_at' => $date
        ]);
        return redirect()->back();
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('speakers')->where('speaker_event',$id)->delete();
        DB::table('events')->where('id',$id)->delete();
        return redirect()->back();
    }
}
