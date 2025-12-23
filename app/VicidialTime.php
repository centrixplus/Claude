<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class VicidialTime extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_call_times";
    public $timestamps = false;

     public static function Status($callid,$shiftday){
        $status=0;
        $status = DB::table('shift_settings')->where('call_id',$callid)->where('shiftday',$shiftday)->count();
        return $status;
    }
     public static function shift1($callid,$shiftday){
        $shift1=0;
        $shifts = DB::table('shift_settings')->select('shift1')->where('call_id',$callid)->where('shiftday',$shiftday)->first();
        if ($shifts) {
           $shift1=$shifts->shift1;
        }
        return $shift1;
    }
     public static function shift1start($callid,$shiftday){
        $shift1=0;
        $shifts = DB::table('shift_settings')->select('shift1start')->where('call_id',$callid)->where('shiftdaystart',$shiftday)->first();
        if ($shifts) {
           $shift1=$shifts->shift1start;
        }
        return $shift1;
    }
     public static function shift2start($callid,$shiftday){
        $shift2=0;
        $shifts = DB::table('shift_settings')->select('shift2start')->where('call_id',$callid)->where('shiftdaystart',$shiftday)->first();
        if ($shifts) {
           $shift2=$shifts->shift2start;
        }
        return $shift2;
    }
     public static function shift2($callid,$shiftday){
        $shift2=0;
        $shifts = DB::table('shift_settings')->select('shift2')->where('call_id',$callid)->where('shiftday',$shiftday)->first();
        if ($shifts) {
           $shift2=$shifts->shift2;
        }
        return $shift2;
    }
    public static function timeshift($time,$shiftstatus="0"){
      if (!empty($time)) {
        $shifttime = date("Hi",strtotime($time));
      }
      else{
        $shifttime = "0";
      }
      if ($shiftstatus == "1" && $shifttime <= 1200) {
         $shifttime = $shifttime + 2400;
      }
      return $shifttime;
    }
    public static function dayname($shiftday){
        if ($shiftday == 'ct_saturday_stop') {
           $shiftday='saturday';
        }
        else if ($shiftday == 'ct_sunday_stop') {
           $shiftday='sunday';
        }
        else if ($shiftday == 'ct_monday_stop') {
           $shiftday='monday';
        }
        else if ($shiftday == 'ct_tuesday_stop') {
           $shiftday='tuesday';
        }
        else if ($shiftday == 'ct_wednesday_stop') {
           $shiftday='wednesday';
        }
        else if ($shiftday == 'ct_thursday_stop') {
           $shiftday='thursday';
        }
        else {
           $shiftday='friday';
        }
        return ucfirst($shiftday);
    }
    public static function daynamestart($shiftday){
        if ($shiftday == 'ct_saturday_stop') {
           $shiftday='ct_saturday_start';
        }
        else if ($shiftday == 'ct_sunday_stop') {
           $shiftday='ct_sunday_start';
        }
        else if ($shiftday == 'ct_monday_stop') {
           $shiftday='ct_monday_start';
        }
        else if ($shiftday == 'ct_tuesday_stop') {
           $shiftday='ct_tuesday_start';
        }
        else if ($shiftday == 'ct_wednesday_stop') {
           $shiftday='ct_wednesday_start';
        }
        else if ($shiftday == 'ct_thursday_stop') {
           $shiftday='ct_thursday_start';
        }
        else {
           $shiftday='ct_thursday_start';
        }
        return $shiftday;
    }
}
