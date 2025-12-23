<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Auth;


class VicidialList extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_list";
    public $timestamps = false;

    // Relationship to VicidialLists for eager loading
    public function vicidialList()
    {
        return $this->belongsTo('App\VicidialLists', 'list_id', 'list_id');
    }

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::addGlobalScope('list_id', function(Builder $builder) {
    //         $listids = Auth::user()->listids;
    //         $builder->whereIn('list_id',explode(",", $listids));
    //     });
    // }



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
            else if($status == 'Dispo'){
                $status = 'Answered Dispo';
            }
            
            return $status;
    }

    public static function Details($id){
    $divhtml = "";
    $app = VicidialList::select('lead_id','entry_date','modify_date','list_id','status','phone_number','user','called_count')->where('lead_id',$id)->first();
   
    if ($app) {
        $divhtml = "
                    <td>".$app->lead_id."</td>
                    <td>".$app->phone_number."</td>
                    <td>".VicidialLists::FindName($app->list_id)."</td>
                    <td>".VicidialLists::Status($app->status)."</td>
                    <td>".$app->user."</td>
                    <td>".$app->entry_date."</td>
                    <td>".$app->modify_date."</td>
                    ";
    }
    else{ 
        $divhtml = "<td></td><td></td><td></td><td></td><td></td><td></td><td></td>";
    }

    return "$divhtml";
    }
}





