<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use Session;
use DB;
use App\VicidialUsers;
use App\VicidialTime;

class TimecronController extends Controller
{

    public function updateMorning()
    {
        $count = 0;
        DB::table('cronlog')->insert(['name'=>"Timing Update Morning",'date_added'=>date('Y-m-d H:i:s')]);
        $shifts = DB::table('shift_settings')->where('delete_status','0')->get();
        $cdate=date('Y-m-d');
        foreach ($shifts as $list) {
           if($cdate <=$list->shiftdate){
             VicidialTime::where('call_time_id',$list->call_id)->update([$list->shiftday=>$list->shift1,$list->shiftdaystart=>$list->shift1start]);
            $count++;
           }
        }
        return $count;
    }

    public function updateEvening()
    {
        $count = 0;
        DB::table('cronlog')->insert(['name'=>"Timing Update Evenings",'date_added'=>date('Y-m-d H:i:s')]);
        $cdate=date('Y-m-d');
        $shifts = DB::table('shift_settings')->where('delete_status','0')->get();
        foreach ($shifts as $list) {
            if($cdate <=$list->shiftdate){
              VicidialTime::where('call_time_id',$list->call_id)->update([$list->shiftday=>$list->shift2,$list->shiftdaystart=>$list->shift2start]);
            $count++;
            }
        }
        return $count;
    }


    public function updatecronbtn($value="")
    {
        if ($value == "Morning") {
            $count = $this->updateMorning();
        }
        elseif ($value == "Evening") {
            $count = $this->updateEvening();
        }
        $alert = $count.' Shift Is Updated';
        return redirect('/shiftsettings')->with('alert', $alert);
    }

    public function shiftsettings()
    {
        //echo getdate(); exit();
        $calltimes = VicidialTime::get();
        $settings = DB::table('shift_settings')->where('delete_status','0')->get();

        return view('list.shiftsetting',compact('settings','calltimes'));
    }
    public function shiftsettingstore(Request $request)
    {
        $shift1start = VicidialTime::timeshift($request->shift1start,'0'); 
        $shift1 = VicidialTime::timeshift($request->shift1,'0'); 
        $shift2start = VicidialTime::timeshift($request->shift2start,'0'); 
        $shift2 = VicidialTime::timeshift($request->shift2,'1'); 
        // echo $shift1;
        // print_r($request->all()); exit();
        foreach($request->callids as $callid){
        foreach($request->daynames as $days){
        $istatus = VicidialTime::Status($callid,$days);
        $daynamestart = VicidialTime::daynamestart($days);
        //echo $callid.' '.$days.'<br>';
        if ($istatus == '0') {
            DB::table('shift_settings')->insert(['call_id'=>$callid,'shiftday'=>$days,'shiftdaystart'=>$daynamestart,'shift1'=>$shift1,'shift2'=>$shift2,'shift1start'=>$shift1start,'shift2start'=>$shift2start,'shiftdate'=>$request->shiftdate]);
        }
        else{
            DB::table('shift_settings')->where('call_id',$callid)->where('shiftday',$days)->update(['shiftdaystart'=>$daynamestart,'shift1'=>$shift1,'shift2'=>$shift2,'shift1start'=>$shift1start,'shift2start'=>$shift2start,'shiftdate'=>$request->shiftdate]);
        }
        }
        }
        //exit();
        return redirect('/shiftsettings');
    }

    public function shiftset1() {
        date_default_timezone_set('Asia/Kuwait');

        $days = array('sunday','saturday','monday','tuesday','wednesday','thursday');

        $ingroupsbk = 'Mariam,Arousbahar,New_Saray,Masalek,HOPE_Anima,Adeeba_Cli,M1-TIMING,AFTERWORK,HayaPhysio,DrIdolClin,Wecare';
        $ingroups = 'Wecare,Mindwell,AhmadAlKan,New_Joiner,DrIdolClin,Masalek,LifeLine';
        $ingroups2 = 'Mariam';
        $cday = strtolower(date("l"));
        $cdate = date("Y-m-d");

        if ($cday!='friday' && $cdate >= '2025-03-31') {
            VicidialTime::whereIn('call_time_id',explode(",",$ingroups))->update(['ct_'.$cday.'_start'=>'0830','ct_'.$cday.'_stop'=>'2100']);
            //VicidialTime::whereIn('call_time_id',explode(",",$ingroups2))->update(['ct_'.$cday.'_start'=>'1000','ct_'.$cday.'_stop'=>'1600']);
        }
        else if ($cday=='friday'){
            //VicidialTime::where('call_time_id','Masalek')->update(['ct_'.$cday.'_start'=>'1100','ct_'.$cday.'_stop'=>'1700']);
            // VicidialTime::where('call_time_id','HOPE_Anima')->update(['ct_'.$cday.'_start'=>'1000','ct_'.$cday.'_stop'=>'1600']);
        }
        DB::table('cronlog')->insert(['name'=>'shift1 updated - '.$cday, 'date_added'=>date("Y-m-d H:i:s")]);
    }

    public function shiftset2() {
        date_default_timezone_set('Asia/Kuwait');

        $ingroupsbk = 'Mariam,Arousbahar,New_Saray,Masalek,HOPE_Anima,Adeeba_Cli,M1-TIMING,AFTERWORK,HayaPhysio,DrIdolClin,Wecare';
        $ingroups = 'Wecare,Mindwell,AhmadAlKan,New_Joiner,DrIdolClin,Masalek,LifeLine';
        $cday = strtolower(date("l"));
        $cdate = date("Y-m-d");
        if ($cday!='friday' && $cdate <= '2025-03-31') {
            VicidialTime::whereIn('call_time_id',explode(",",$ingroups))->update(['ct_'.$cday.'_start'=>'2000','ct_'.$cday.'_stop'=>'2600']);
        }
        else if ($cday=='friday'){
            VicidialTime::where('call_time_id','Masalek')->update(['ct_'.$cday.'_start'=>'2000','ct_'.$cday.'_stop'=>'2600']);
            // VicidialTime::where('call_time_id','HOPE_Anima')->update(['ct_'.$cday.'_start'=>'2000','ct_'.$cday.'_stop'=>'2600']);
        }
        DB::table('cronlog')->insert(['name'=>'shift2 updated - '.$cday, 'date_added'=>date("Y-m-d H:i:s")]);
    }

    public function shiftsettingupdate() {
        date_default_timezone_set('Asia/Kuwait');

        $s1start = "0900"; $s1end = "1700";
        $s2start = "2000"; $s2end = "0200";
        $fstart = "2400"; $fend = "2400";
        $ctime = (date("H")*100)+date("i");
        $cdate = date("Y-m-d");
        $cday = strtolower(date("l"));
        //echo $ctime."  s<br>";
        $ingroupsbk = 'M1-TIMING,Wecare,HOPE_Anima,HaddadTime,Mindwell,Dental8,RVMC,Arousbahar,Opal_Denta,MAD_Recove,Mariam,HayaPhysio';

        $ingroupsbk2 = 'Mariam,Arousbahar,New_Saray,Masalek,HOPE_Anima,Adeeba_Cli,M1-TIMING,AFTERWORK,HayaPhysio,DrIdolClin,Wecare';
        $ingroups = 'Wecare,Mindwell,AhmadAlKan,New_Joiner,DrIdolClin,Masalek,Dar_albara,LifeLine';


        if ($cday!='friday' && $cdate >= '2025-03-01' && $cdate <= '2025-03-31') {
            if($ctime>$s1end){
                VicidialTime::whereIn('call_time_id',explode(",",$ingroups))->update(['ct_'.$cday.'_start'=>$s2start,'ct_'.$cday.'_stop'=>$s2end]);
                //echo 'ct_'.$cday.'_start=>'.$s2start,'ct_'.$cday.'_stop=>'.$s2end;
            }
            else{
                VicidialTime::whereIn('call_time_id',explode(",",$ingroups))->update(['ct_'.$cday.'_start'=>$s1start,'ct_'.$cday.'_stop'=>$s1end]);
                //echo 'ct_'.$cday.'_start=>'.$s1start,'ct_'.$cday.'_stop=>'.$s1end;
            }
        }
        else if ($cday=='friday'){

            $s1startma = "1100"; $s1endma = "1700";
            $s2startma = "2000"; $s2endma = "0200";
            if($ctime>$s1endma){
                VicidialTime::where('call_time_id','Masalek')->update(['ct_'.$cday.'_start'=>$s2startma,'ct_'.$cday.'_stop'=>$s2endma]);
            }
            else{
                VicidialTime::whereIn('call_time_id','Masalek')->update(['ct_'.$cday.'_start'=>$s1startma,'ct_'.$cday.'_stop'=>$s1endma]);
            }

            $s1startha = "1100"; $s1endha = "1700";
            $s2startha = "2000"; $s2endha = "0200";
            if($ctime>$s1endha){
                VicidialTime::where('call_time_id','Dar_albara')->update(['ct_'.$cday.'_start'=>$s2startha,'ct_'.$cday.'_stop'=>$s2endha]);
            }
            else{
                VicidialTime::whereIn('call_time_id','Dar_albara')->update(['ct_'.$cday.'_start'=>$s1startha,'ct_'.$cday.'_stop'=>$s1endha]);
            }

        }
        DB::table('cronlog')->insert(['name'=>'shift1 testing - '.$cday.'/'.$ctime, 'date_added'=>date("Y-m-d H:i:s")]);

    }


}




