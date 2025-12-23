<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Auth;
 

class VicidialCloserLog extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_closer_log";
    public $timestamps = false;

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::addGlobalScope('list_id', function(Builder $builder) {
    //     	$listids = Auth::user()->listids;
    //         $builder->whereIn('list_id',explode(",", $listids));
    //     });
    // }

    public static function CheckMissed($phone,$call_date){   
    	$mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';
		$phone = substr($phone, -8);
	         $status_answer = VicidialCloserLog::where('phone_number','like','%'.$phone)->where('call_date','>',$call_date)->whereNotIn('status',explode(",", $mstatus))->count();
	         $status_log = VicidialLog::where('phone_number','like','%'.$phone)->where('call_date','>',$call_date)->count();
	         $status = 'Missed';
	         if($status_log > 0){
	         	$status = 'CallBack';
	         }
	         if($status_answer > 0){
	         	$status = 'Answer';
	         }
	    return $status;
    }
    public static function CheckMissedspan($status){  
		    if ($status == 'Answer') {
		     	$statushtml = '<span class="badge font-size-12 bg-success">Answer</span>';
		     } 
		    else if ($status == 'CallBack') {
		     	$statushtml = '<span class="badge font-size-12 bg-warning">Call Back</span>';
		     } 
		    else {
		     	$statushtml = '<span class="badge font-size-12 bg-danger">Missed</span>';
		     } 
	    return $statushtml;
    }
}
