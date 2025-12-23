<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class VicidialList1 extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_list";
    public $timestamps = false;

    public static function updatelistids(){
        $campaign_id = Auth::user()->campaign;
        $user_id = Auth::user()->id;
        $lists = "";
        $listnames = VicidialLists1::select('list_id')->whereIn('campaign_id',explode(",", $campaign_id))->get();
        foreach ($listnames as $key => $value) {
          $listids[] = $value->list_id;
        }
        if (count($listnames)>0) {
          $lists = implode(",", $listids);
        }
        User::where('id',$user_id)->update(['listids'=>$lists]);
    }
    

    public static function Details($id){
    $divhtml = "";
    $app = VicidialList::select('lead_id','entry_date','modify_date','list_id','status','phone_number','user','called_count','vendor_lead_code')->where('lead_id',$id)->first();
   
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

    public static function updatelists(){

        $currentdate = date("Y-m-d");
        $currentdate1 = date('Y-m-d', strtotime("+1 day", strtotime($currentdate)));
        $nadrop = 'NA,DROP,B,DA,NANQUE';
        $droplists = VicidialList1::select('phone_number','status','modify_date','entry_date','lead_id')->whereBetween('entry_date',[$currentdate, $currentdate1])->where('user','!=','VDAD')->whereIn('status',explode(",", $nadrop))->get();
        foreach($droplists as $droplist){
            $phone = substr($droplist->phone_number, -8);
             $status_answer = VicidialCloserLog::select('user')->where('phone_number','like','%'.$phone)->where('call_date','>',$droplist->entry_date)->where('status','!=','DROP')->first();
             $status_log = VicidialLog::where('phone_number','like','%'.$phone)->where('call_date','>',$droplist->entry_date)->first();
            
            if(count($status_answer) > 0){
                VicidialList::where('lead_id',$droplist->lead_id)->update(['status'=>'Answer','user'=>$status_answer->user]);
             }
            if(count($status_log) > 0){
                VicidialList1::where('lead_id',$droplist->lead_id)->update(['status'=>'Answer','user'=>$status_log->user]);
            } 

        }

        VicidialList1::where('user','VDAD')->where('status','Answer')->update(['status'=>'NA']);
    }


}





