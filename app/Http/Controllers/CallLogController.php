<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\VicidialLog;
use App\VicidialCloserLog;
use App\VicidialList;
use App\VicidialLists;
use App\Average;

class CallLogController extends Controller
{
    public function outbound($fromdate='',$todate='',$phone='All',$listid='All'){

		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d');
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $dial_logs = VicidialLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','alt_dial','end_epoch')->whereBetween('call_date',[$fromdate, $todate1]);

        if($listid != 'All'){
            $dial_logs = $dial_logs->where('phone_number','like',$listid.'%');
        } 
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        } 
        else{ $phone = ''; }        
        $dial_logs = $dial_logs->get();

        $group_lists = DB::table('group_lists')->where('delete_status','0')->orderBy('name','asc')->get();

    	return view('calls.outbound',compact('fromdate','todate','todate1','phone','listid','dial_logs','group_lists'));
    }

    public function inbound($fromdate='',$todate='',$phone='All',$campaign='All'){

		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d');
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $dial_logs = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->whereBetween('call_date',[$fromdate, $todate1]);

        if($campaign != 'All'){
            $dial_logs = $dial_logs->whereIn('campaign_id',explode(",",$campaign));
        } 
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        } 
        else{ $phone = ''; }         
        $dial_logs = $dial_logs->get();

        $group_lists = DB::table('group_lists')->where('delete_status','0')->orderBy('name','asc')->get();

    	return view('calls.inbound',compact('fromdate','todate','todate1','phone','campaign','dial_logs','group_lists'));
    }

    public function missed($fromdate='',$todate='',$phone='All',$campaign='All',$type='All',$upload='0'){
        $divhtml ='';
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';

        $dial_logs = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec')->whereBetween('call_date',[$fromdate, $todate1])->whereIn('status',explode(",", $mstatus));

        if($campaign != 'All'){
            $dial_logs = $dial_logs->where('campaign_id',$campaign);
        }
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        } 
        else{ $phone = ''; }       
        $dial_logs = $dial_logs->get();
        $sno =0;
        foreach ($dial_logs as $log) {
            $CheckMissed = VicidialCloserLog::CheckMissed($log->phone_number,$log->call_date);
            if ($type == 'All') {
                $divhtml .='<tr> 
                <td>'.$log->lead_id.'</td> 
                <td>'.$log->phone_number.'</td> 
                <td>'.$log->campaign_id.'</td> 
                <td>'.$log->call_date.'</td> 
                <td>'.VicidialList::Status($log->status).'</td>  
                <td>'.VicidialCloserLog::CheckMissedspan($CheckMissed).'</td> 
                <td>'.$log->user.'</td> 
                <td>'.VicidialLists::FindName($log->list_id).'</td> 
                <td>'.$log->campaign_id.'</td> 
                <td>'.Average::toMinutes($log->length_in_sec).'</td> 
                </tr>'; 
            }
            else if ($type == $CheckMissed) {
                $divhtml .='<tr> 
                <td>'.$log->lead_id.'</td> 
                <td>'.$log->phone_number.'</td> 
                <td>'.$log->campaign_id.'</td> 
                <td>'.$log->call_date.'</td> 
                <td>'.VicidialList::Status($log->status).'</td>  
                <td>'.VicidialCloserLog::CheckMissedspan($CheckMissed).'</td> 
                <td>'.$log->user.'</td> 
                <td>'.VicidialLists::FindName($log->list_id).'</td> 
                <td>'.$log->campaign_id.'</td> 
                <td>'.Average::toMinutes($log->length_in_sec).'</td> 
                </tr>'; 
            }
            if ($upload =='1' && $CheckMissed == 'Missed') {
                //echo $log->phone_number.'   /  '.$sno++.' <br>';
                VicidialList::where('lead_id',$log->lead_id)->where('status','!=','Answer')->update(['called_since_last_reset'=>'N','status'=>'NEW']); 
                DB::table('leadbackup')->where('leadid',$log->lead_id)->update(['update_status'=>'reset']);
            }
        }

        return view('calls.missed',compact('fromdate','todate','todate1','phone','campaign','type','divhtml'));
    }

    public function newmissed($fromdate='',$todate='',$phone='All',$campaign='All',$type='All',$upload='0'){
        $divhtml ='';
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';

        $dial_logs = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec')->whereBetween('call_date',[$fromdate, $todate1])->whereIn('status',explode(",", $mstatus));

        if($campaign != 'All'){
            $dial_logs = $dial_logs->where('campaign_id',$campaign);
        }
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        }
        else{ $phone = ''; }
        $dial_logs = $dial_logs->get();
        $sno =0;
        foreach ($dial_logs as $log) {
            $CheckMissed = VicidialCloserLog::CheckMissed($log->phone_number,$log->call_date);
            if ($type == 'All') {
                $divhtml .='<tr>
                <td><strong>'.$log->phone_number.'</strong></td>
                <td><span class="badge">'.$log->campaign_id.'</span></td>
                <td><small class="text-muted">'.$log->call_date.'</small></td>
                <td>'.VicidialList::Status($log->status).'</td>
                <td>'.VicidialCloserLog::CheckMissedspan($CheckMissed).'</td>
                <td>'.$log->user.'</td>
                <td>'.$log->campaign_id.'</td>
                <td><strong>'.Average::toMinutes($log->length_in_sec).'</strong></td>
                </tr>';
            }
            else if ($type == $CheckMissed) {
                $divhtml .='<tr>
                <td><strong>'.$log->phone_number.'</strong></td>
                <td><span class="badge">'.$log->campaign_id.'</span></td>
                <td><small class="text-muted">'.$log->call_date.'</small></td>
                <td>'.VicidialList::Status($log->status).'</td>
                <td>'.VicidialCloserLog::CheckMissedspan($CheckMissed).'</td>
                <td>'.$log->user.'</td>
                <td>'.$log->campaign_id.'</td>
                <td><strong>'.Average::toMinutes($log->length_in_sec).'</strong></td>
                </tr>';
            }
            if ($upload =='1' && $CheckMissed == 'Missed') {
                VicidialList::where('lead_id',$log->lead_id)->where('status','!=','Answer')->update(['called_since_last_reset'=>'N','status'=>'NEW']);
                DB::table('leadbackup')->where('leadid',$log->lead_id)->update(['update_status'=>'reset']);
            }
        }

        return view('calls.newmissed',compact('fromdate','todate','todate1','phone','campaign','type','divhtml'));
    }
}







