<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;

class AppointmentsController extends Controller
{
    public function appointments($fromdate='',$todate='')
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
       // echo $mobile;

        $campaignids = Session::get('campaignid');

        
        if (empty($fromdate) && empty($todate)){
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d");
        }
        

        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $appointments = DB::table('appointments')->whereBetween('appointment_date',[$fromdate, $todate1]);

        if(!empty($campaignids)){
            $appointments = $appointments->whereIn('campaign_id',explode(",", $campaignids));
        }
        $appointments = $appointments->orderBy('id','desc')->get();
    

        return view('appointments',compact('appointments','fromdate','todate'));
    }
}
