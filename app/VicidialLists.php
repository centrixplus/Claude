<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Auth;


class VicidialLists extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_lists";
    public $timestamps = false;
 
    // protected static function boot()
    // {
    //     parent::boot();

    //     static::addGlobalScope('list_id', function(Builder $builder) {
    //         $listids = Auth::user()->listids;
    //         $builder->whereIn('list_id',explode(",", $listids));
    //     });
    // }


    public static function Options($id){
        $divhtml =  '<option value="All">Select All</option>';
        
        $lists = VicidialLists::select('list_id','list_name')->get();
        if (count($lists) > 0) {
        foreach($lists as $list){
            if ($list->list_id == $id) { $selected =  ' selected'; }else{ $selected =  ''; }
            $divhtml .= '<option value="'.$list->list_id.'"'.$selected.'>'.$list->list_name.'</option>';
        }
        }
        return $divhtml;
    }
    public static function Options1($id){
        $divhtml =  '<option value="0">All</option>';
        
        $lists = VicidialLists::select('list_id','list_name')->get();
        if (count($lists) > 0) {
        foreach($lists as $list){
            if ($list->list_id == $id) { $selected =  ' selected'; }else{ $selected =  ''; }
            $divhtml .= '<option value="'.$list->list_id.'"'.$selected.'>'.$list->list_name.'</option>';
        }
        }
        return $divhtml;
    }

    public static function FindName($id){
        $listnames = VicidialLists::select('list_name')->where('list_id',$id)->first();
        $listname =  '';
        if($listnames){ $listname =  $listnames->list_name; }
		return "$listname";
	}

    public static function Status($status){
            if($status == 'B'){
                $status = 'Busy';
            }
            else if($status == 'NA'){
                $status = 'No Answer';
            }
            else if($status == 'PU'){
                $status = 'Phone Picked';
            }
            else if($status == 'PM'){
                $status = 'Message Played';
            }
            else if($status == 'AB'){
                $status = 'Phone Busy';
            }
            else if($status == 'ADC'){
                $status = 'Disconnected';
            }
            else if($status == 'NEW'){
                $status = 'Dialable';
            }
            
            return $status;
    } 
}




