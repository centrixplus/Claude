<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use Auth;
use App\VicidialAutoCalls;
use App\VicidialAgentLog; 
use App\VicidialLiveAgent; 
use App\VicidialLog;
use App\VicidialCloserLog;
use App\VicidialList;
use App\VicidialLists; 
use App\Average; 
use App\Enquiry; 
use App\VicidialIngroup; 
use App\User;  
use App\VicidialList1;
use Redirect;

class DashboardController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); 
    }
    
    public function index($fromdate='',$todate=''){
		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d'); 
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';

        $outbound = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->count();
        $outbound_connected = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('length_in_sec','>','0')->count();
        $inbound = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->count();
        $missed = VicidialCloserLog::whereIn('status',explode(",", $mstatus))->whereBetween('call_date',[$fromdate, $todate1])->count();

        $withinsla = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('queue_seconds','<=',Auth::user()->qsecs)->count();
        $withoutsla = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('queue_seconds','>',Auth::user()->qsecs)->count();
        
        $answeredsla = $withinsla+$withoutsla;

        $slapercentage = Average::MathPER($withinsla,$answeredsla);
        $notslapercentage = Average::MathPER($withoutsla,$answeredsla);


        $list_idss = DB::table('group_lists')->select('id','key','name','ingroups')->where('active_status','0')->where('delete_status','0')->get();   
        $ctime = date("H:i:s");
        $agent_schedulelists = DB::table('agent_schedulelists')->whereBetween('date',[$fromdate, $todate1])->where('starttime','<=',$ctime)->where('endtime','>=',$ctime)->where('delete_status','0')->get();


    	return view('dashboard',compact('fromdate','todate','todate1','outbound','outbound_connected','inbound','missed','list_idss','slapercentage','notslapercentage','agent_schedulelists'));
    }
    
    public function projectdashboard(){
        $list_idss = DB::table('group_lists')->select('id','key','name')->where('active_status','0')->where('delete_status','0')->get(); 

        $liveagents = VicidialLiveAgent::select('live_agent_id','user','extension','status','campaign_id','conf_exten','calls_today','closer_campaigns')->orderBy('status','asc')->get(); 
        return view('projectdashboard',compact('list_idss','liveagents'));
    }

    public function listdashboard($fromdate='',$todate='',$listid="0",$datetype="1"){
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d'); 
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        if($datetype != '2'){ $dateby = "modify_date"; }
        else{ $dateby = "entry_date"; }

        VicidialList1::updatelists();
        $dial_lists_new = VicidialList::where('list_id',$listid)->where('status','NEW')->count();
        $dial_lists_ans = VicidialLog::where('list_id',$listid)->where('status','answer')->count();
        $dial_lists_b = VicidialLog::where('list_id',$listid)->where('status','B')->count();
        $dial_lists_na = VicidialLog::where('list_id',$listid)->where('status','NA')->count();
        $dial_lists_drop = VicidialLog::where('list_id',$listid)->where('status','DROP')->count();
        $dial_lists_total = VicidialLog::where('list_id',$listid)->count();

        $dial_lists_new1 = VicidialList::where('list_id',$listid)->where('status','NEW')->count();
        $dial_lists_ans1 = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$listid)->where('status','answer')->count();
        $dial_lists_b1 = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$listid)->where('status','B')->count();
        $dial_lists_na1 = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$listid)->where('status','NA')->count();
        $dial_lists_drop1 = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$listid)->where('status','DROP')->count();
        //$dial_lists_total1 = VicidialLog::whereBetween($dateby,[$fromdate, $todate1])->where('list_id',$listid)->count();
        $dial_lists_total1 = $dial_lists_new1+$dial_lists_ans1+$dial_lists_b1+$dial_lists_na1+$dial_lists_drop1;

        $list_ids = VicidialLists::select('list_id','list_name')->where('list_id',$listid)->first(); 

      return view('listdashboard',compact('fromdate','todate','todate1','listid','datetype','list_ids','dial_lists_new','dial_lists_ans','dial_lists_b','dial_lists_na','dial_lists_drop','dial_lists_total','dial_lists_new1','dial_lists_ans1','dial_lists_b1','dial_lists_na1','dial_lists_drop1','dial_lists_total1'));
    }

    public function realtime(){
        $fromdate = date('Y-m-d');
        $todate = date('Y-m-d'); 
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';

        $outbound = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->count();
        $outbound_connected = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('length_in_sec','>','0')->count();
        $inbound = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->count();
        $missed = VicidialCloserLog::whereIn('status',explode(",", $mstatus))->whereBetween('call_date',[$fromdate, $todate1])->count();

        $liveagents = VicidialLiveAgent::select('live_agent_id','user','extension','status','campaign_id','conf_exten','calls_today')->orderBy('status','asc')->get();
        $actives = $liveagents->count();
        $lstatus = 'LIVE,INCALL';
        $lives = $liveagents->whereIn('status',explode(",", $lstatus))->count();
        $pauses = $liveagents->where('status','PAUSED')->count();
        $wstatus = 'READY,CLOSER';
        $waits = $liveagents->whereIn('status',explode(",", $wstatus))->count();

      return view('realtime',compact('fromdate','todate','todate1','outbound','outbound_connected','inbound','missed','actives','lives','pauses','waits'));
    }

    public function getnetmissed($fdate,$tdate){

    $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';
    $count = 0;
    $missed_total = VicidialCloserLog::whereBetween('call_date',[$fdate, $tdate])->count();
    $missedcalls = VicidialCloserLog::select('phone_number','call_date')->whereBetween('call_date',[$fdate, $tdate])->whereIn('status',explode(",", $mstatus))->get();
    foreach ($missedcalls as $missed) { 
        $phone = substr($missed->phone_number, -8);
         $status_answer = VicidialCloserLog::where('phone_number','like','%'.$phone)->whereBetween('call_date',[$fdate, $tdate])->where('call_date','>',$missed->call_date)->whereNotIn('status',explode(",", $mstatus))->count();
         $status_log = VicidialLog::where('phone_number','like','%'.$phone)->where('call_date','>',$missed->call_date)->count();
         if($status_answer == 0 && $status_log == 0){
         	$count++;
         }
    }
    $percentage = Average::MathPER($count,$missed_total);
    echo json_encode(array("count"=>$count,"percentage"=>$percentage));

    }


    public function gettopagents($fromdate,$todate1){

        $qsecs = Auth::user()->qsecs;
		$agenthtml = '';
		$vicidial_agent_log = VicidialAgentLog::join('vicidial_users', 'vicidial_agent_log.user', '=', 'vicidial_users.user')->whereBetween('event_time',[$fromdate, $todate1])->where('talk_sec','<','65000')->where('pause_sec','<','65000')->where('wait_sec','<','65000')->where('dispo_sec','<','65000')->where('status','!=',null);
		$top_agents = $vicidial_agent_log->select('vicidial_agent_log.user', DB::raw('count(*) as calls'))->addSelect('vicidial_users.full_name','vicidial_agent_log.user_group')->groupBy('vicidial_agent_log.user','vicidial_users.full_name')->orderBy('calls','desc')->skip(0)->take(20)->get();
		$agentcounts = VicidialAgentLog::select('user','event_time')->whereBetween('event_time',[$fromdate, $todate1])->where('status','!=',null)->count();


		foreach ($top_agents as $agent){
			$ainbound = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('user',$agent->user)->count();
			$aoutbound = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('user',$agent->user)->count();
			$aoutbound1 = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('length_in_sec','>','0')->where('user',$agent->user)->count();  
			$Slevel = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('queue_seconds','<=',$qsecs)->where('user',$agent->user)->count();    
			$all_secs = VicidialAgentLog::select('user','status','talk_sec','pause_sec','wait_sec','dispo_sec','dead_sec','user_group','campaign_id')->where('status','!=',null)->where('user',$agent->user)->whereBetween('event_time',[$fromdate, $todate1])->get();  

			$occ_time =$all_secs->sum('talk_sec')+$all_secs->sum('pause_sec')+$all_secs->sum('dispo_sec');  
			$log_time =$occ_time+$all_secs->sum('wait_sec');

			if ($log_time != '0') {
			$logperc = 100/$log_time;
			$occperc = $occ_time*$logperc;
			$occperc = number_format((float)$occperc, 2, '.', '');
			}
			else{
			$occperc = 0;
			}

			if ($ainbound != '0') {
			$inbperc = 100/$ainbound;
			$Slevelperc = $Slevel*$inbperc;
			$Slevelperc = number_format((float)$Slevelperc, 2, '.', '');
			}
			else{ $Slevelperc = 0; }     
			$ccount = Average::MathPER($agent->calls,$agentcounts);

			$agenthtml .= '<tr>';
			$agenthtml .= '<td>'.$agent->full_name.'</td>';
			$agenthtml .= '<td><span class="text-primary">'.$agent->calls.'</span></td>'; 
			$agenthtml .= '<td>'.$ainbound.'</td>';  
			$agenthtml .= '<td>'.$aoutbound.'</td>';  
			$agenthtml .= '<td>'.$aoutbound1.'</td>';  
			$agenthtml .= '<td>'.$ccount.'%</td>';
			$agenthtml .= '<td>'.$Slevelperc.' %</td>';
			$agenthtml .= '<td>'.$occperc.' %</td>';
			$agenthtml .= '</tr>';
		}

    echo json_encode(array("agenthtml"=>$agenthtml));

    }


    public function getliveproject($key=""){
        // $liveagents = VicidialLiveAgent::select('live_agent_id','user','extension','status','campaign_id','conf_exten','calls_today','closer_campaigns')->where('closer_campaigns','like','%'.$key.'%')->orderBy('status','asc')->get();
        // $html = view('extras.liveagent',compact('liveagents'))->render();

        $list_idss = DB::table('group_lists')->select('id','key','name')->where('active_status','0')->where('delete_status','0')->get(); 
        $liveagents = VicidialLiveAgent::select('live_agent_id','user','extension','status','campaign_id','conf_exten','calls_today','closer_campaigns')->orderBy('status','asc')->get(); 
        $html = view('extras.liveproject',compact('list_idss','liveagents'))->render();

        return response()->json(['key'=>$key,'html'=>$html]);
    }
    public function getlivaeagents(){

		$divhtml = '';  

            $liveagents = VicidialLiveAgent::select('live_agent_id','user','extension','status','campaign_id','conf_exten','calls_today')->orderBy('status','asc')->get();

            foreach ($liveagents as $live){

                      $pause_code = '';
                      if($live->status == 'PAUSED') {
                      $pausecode = VicidialAgentLog::select('user','sub_status','agent_log_id')->where('user',$live->user)->orderBy('agent_log_id','desc')->first();
                      if ($pausecode) {
                        if($pausecode->sub_status == 'Smokin'){
                          $pause_code = '<span class="badge font-size-12 bg-info">Smoking</span>';
                        }
                        else if($pausecode->sub_status == 'Specia'){
                          $pause_code = '<span class="badge font-size-12 bg-info">Special Task</span>';
                        }
                        else if($pausecode->sub_status == 'Washro'){
                          $pause_code = '<span class="badge font-size-12 bg-info">Washroom</span>';
                        }
                        else if($pausecode->sub_status == 'Traini'){
                          $pause_code = '<span class="badge font-size-12 bg-info">Training</span>';
                        }
                        else if($pausecode->sub_status == 'Meatin'){
                          $pause_code = '<span class="badge font-size-12 bg-info">Meating</span>';
                        }
                        else if(!empty($pausecode->sub_status)){
                          $pause_code = '<span class="badge font-size-12 bg-info">'.$pausecode->sub_status.'</span>';
                        }
                      }
                      }

              $divhtml .= '<tr>';
                  $divhtml .= '<td>'.$live->extension.'</td>';
                  $divhtml .= '<td>'.$live->user.'</td>';
                  $divhtml .= '<td>'.$live->conf_exten.'</td>';
                  if ($live->status == 'CLOSER') {
                  $divhtml .= '<td><span class="badge font-size-12 bg-success">READY</span></td>';                      
                  }
                  else if ($live->status == 'INCALL') {
                  $divhtml .= '<td><span class="badge font-size-12 bg-success">'.$live->status.'</span></td>';                      
                  }
                  else if ($live->status == 'PAUSED') {
                  $divhtml .= '<td><span class="badge font-size-12 bg-warning">'.$live->status.'</span> '.$pause_code.'</td>';                      
                  }else{                   
                  $divhtml .= '<td><span class="badge font-size-12 bg-info">'.$live->status.'</span></td>';
                  }
                  $divhtml .= '<td>'.$live->campaign_id.'</td>';
                  //$divhtml .= '<td>'.$live->calls_today.'</td>';
              $divhtml .= '</tr>';
            }

    echo json_encode(array("queuehtml"=>$divhtml));

    }

    public function getingroupstats($fdate,$tdate){
        $ingroups = VicidialIngroup::select('group_id','group_name')->orderBy('group_name','asc')->get();
        
        $qsecs = Auth::user()->qsecs;

        $divhtml =  '';
        foreach($ingroups as $ingrp){
            $tcalls = 0;
            $tcalls2 = 0;
            $tcalls3 = 0;

            $aht = 0;
            $aht2 = 0;
            $aht3 = 0;

            $dpercentage = 0;
            $S_levelper = 0;

            $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';
            $tcalls = VicidialCloserLog::select('campaign_id','call_date','status')->whereBetween('call_date',[$fdate, $tdate])->where('campaign_id',$ingrp->group_id)->count();
            $tcalls2 = VicidialCloserLog::select('campaign_id','call_date','status')->whereBetween('call_date',[$fdate, $tdate])->where('campaign_id',$ingrp->group_id)->whereIn('status',explode(",", $mstatus))->count();
            $tcalls3 = VicidialCloserLog::select('campaign_id','call_date','status')->whereBetween('call_date',[$fdate, $tdate])->where('campaign_id',$ingrp->group_id)->where('status','Answer')->count();

            $S_level = VicidialCloserLog::select('campaign_id','call_date','queue_seconds')->whereBetween('call_date',[$fdate, $tdate])->where('queue_seconds','<=',$qsecs)->where('campaign_id',$ingrp->group_id)->count(); 

            $qsecs1 = VicidialCloserLog::select('campaign_id','call_date','queue_seconds','status')->whereBetween('call_date',[$fdate, $tdate])->where('campaign_id',$ingrp->group_id)->sum('queue_seconds'); 
            $qsecs2 = VicidialCloserLog::select('campaign_id','call_date','queue_seconds','status')->whereBetween('call_date',[$fdate, $tdate])->whereIn('status',explode(",", $mstatus))->where('campaign_id',$ingrp->group_id)->sum('queue_seconds'); 
            $qsecs3 = VicidialCloserLog::select('campaign_id','call_date','queue_seconds','status')->whereBetween('call_date',[$fdate, $tdate])->where('status','Answer')->where('campaign_id',$ingrp->group_id)->sum('queue_seconds'); 

            if ($tcalls != '0') {
            $dropperc = 100/$tcalls;

            $dpercentage = $tcalls2*$dropperc;
            $dpercentage = number_format((float)$dpercentage, 2, '.', '');

            $S_levelper = $S_level*$dropperc;
            $S_levelper = number_format((float)$S_levelper, 2, '.', '');
            }

            if ($tcalls3 != '0') {
            $aht = $qsecs3 / $tcalls3;
            }

            if ($tcalls2 != '0') {
            $aht2 = $qsecs2 / $tcalls2;
            }

            if ($tcalls != '0') {
            $aht3 = $qsecs1 / $tcalls;
            }
        $divhtml .= "
                <tr>
                    <td>".$ingrp->group_name."</td>
                    <td>
                      <b>TOTAL CALLS: </b>".$tcalls."<br>
                      <b>TOTAL MISSED CALLS: </b>".$tcalls2."<br>
                      <b>TOTAL ANSWERS: </b>".$tcalls3."<br>
                    </td>
                    <td>
                      <!-- <b>SERVICE LEVEL: </b>".$S_level."<br> -->
                      <b>SERVICE LEVEL PERCENT: </b>".$S_levelper." %<br>
                      <b>MISSED CALLS PERCENT: </b>".$dpercentage." %<br>
                    </td>
                    <td>
                      <b>AHT FOR ANSWERED CALLS: </b>".round($aht)."<br>
                      <b>AHT FOR MISSED CALLS: </b>".round($aht2)."<br>
                      <b>AHT FOR ALL CALLS: </b>".round($aht3)."<br>
                    </td>
                </tr>";

        }
    echo json_encode(array("ingrouphtml"=>$divhtml));

    }

    public function getoutboundsummary($fdate,$tdate){

        $recyclecount = DB::table('opportunity')->whereBetween('date_add',[$fdate, $tdate])->count();
        $dial_lists = VicidialList::select('status','called_count','modify_date')->whereBetween('modify_date',[$fdate, $tdate])->get();

        $outbound_connected =VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('length_in_sec','>','0')->count();
        $outbound_a =VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('status','Answer')->count();
        $outbound_na =VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('status','NA')->count();
        $outbound_b =VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('status','B')->count();
        $outbound_d =VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('status','DROP')->count();

        $dial_total = $dial_lists->count();
        $dial_totalattempt = $dial_lists->sum('called_count');
        $dial_avg = Average::MathZDC($dial_totalattempt,$dial_total);
        $dial_dialable = $dial_lists->where('status','NEW')->count();
        $dial_totalrem = $dial_total-$dial_dialable;
        $dial_connected = $outbound_connected - $recyclecount;
        $dial_ratio = Average::MathPER($dial_connected,$dial_total); 

    echo json_encode(array("dial_total"=>$dial_total,"dial_totalattempt"=>$dial_totalattempt,"dial_avg"=>$dial_avg,"dial_totalrem"=>$dial_totalrem,"dial_dialable"=>$dial_dialable,"dial_connected"=>$dial_connected,"dial_ratio"=>$dial_ratio,"outbound_a"=>$outbound_a,"outbound_na"=>$outbound_na,"outbound_b"=>$outbound_b,"outbound_d"=>$outbound_d));

    }


    public function getlistdetails($id,$fdate,$tdate){

        $listnames = DB::table('group_lists')->where('id',$id)->first();
        $listname =  '';
		if($listnames){ 
        $listname =  $listnames->name; 
        $mstatus = 'NA,DROP,B,DA,NANQUE,TIMEOT,AFTHRS';
        $inbound = VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('length_in_sec','>','0')->where('phone_number','like',$listnames->extension.'%')->count();

        $outbound = VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('phone_number','like',$listnames->extension.'%')->count();
        $outbound_connected = VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('phone_number','like',$listnames->extension.'%')->where('length_in_sec','>','0')->count();

        $inbound = VicidialCloserLog::whereBetween('call_date',[$fdate, $tdate])->whereIn('campaign_id',explode(",",$listnames->ingroups))->count();
        $misseds = VicidialCloserLog::select('phone_number','call_date')->whereBetween('call_date',[$fdate, $tdate])->whereIn('campaign_id',explode(",",$listnames->ingroups))->whereIn('status',explode(",",$mstatus))->get();
        $missedcall = count($misseds);
        $netmissed =  0;
        foreach ($misseds as $missed) { 
        $phone = substr($missed->phone_number, -8);
         $status_answer = VicidialCloserLog::where('phone_number','like','%'.$phone)->whereBetween('call_date',[$fdate, $tdate])->where('call_date','>',$missed->call_date)->whereNotIn('status',explode(",", $mstatus))->count();
         $status_log = VicidialLog::where('phone_number','like','%'.$phone)->where('call_date','>',$missed->call_date)->count();
         if($status_answer == 0 && $status_log == 0){
            $netmissed++;
         }
        }

    	$total = $outbound+$inbound;

        echo json_encode(array("listname"=>$listname,"total"=>$total,"outbound"=>$outbound,"outbound_connected"=>$outbound_connected,"inbound"=>$inbound,"missedcall"=>$missedcall,"netmissed"=>$netmissed));
        }

    }


    public function exportlists($id,$fdate,$tdate,$datetype="1"){

    if($datetype != '2'){ $dateby = "modify_date"; }
    else{ $dateby = "entry_date"; }
    $dial_logs = VicidialLog::select('lead_id','call_date','phone_number','status','list_id','user','called_count')->whereBetween('call_date',[$fdate, $tdate])->where('lead_id','>','0')->where('list_id',$id)->get();
    $dial_lists = VicidialList::select('lead_id','entry_date','phone_number','status','list_id','user','called_count')->where('status','NEW')->where('lead_id','>','0')->where('list_id',$id)->get();

		$divhtml =  '';
		$divheadhtml =  '';
        $divheadhtml .= "<tr> 
                        <th>Lead #</th> 
                        <th>DateTime</th> 
                        <th>Phone Number</th> 
                        <th>List Name</th> 
                        <th>Status</th> 
                        <th>User</th> 
                        <th>Call Count</th>
                        ";
        foreach ($dial_logs as $log) {

                   $listname =  VicidialLists::FindName($id);

                    $divhtml .= "<tr>
                        <td>".$log->lead_id."</td>
                        <td>".$log->call_date."</td>
                        <td>".$log->phone_number."</td>
                        <td>".$listname."</td>
                        <td>".$log->status."</td>
                        <td>".$log->user."</td>
                        <td>".$log->called_count."</td>";
              $divhtml .= "</tr>"; 
        }
        foreach ($dial_lists as $log) {

			       $listname =  VicidialLists::FindName($id);

        			$divhtml .= "<tr>
                        <td>".$log->lead_id."</td>
                        <td>".$log->entry_date."</td>
                        <td>".$log->phone_number."</td>
                        <td>".$listname."</td>
                        <td>".$log->status."</td>
                        <td>".$log->user."</td>
                        <td>".$log->called_count."</td>";
              $divhtml .= "</tr>"; 
        }

    echo json_encode(array("listheadhtml"=>$divheadhtml,"listhtml"=>$divhtml));

    }

    public function exportoutbounds($status,$fdate,$tdate){

        $dial_lists = VicidialLog::whereBetween('call_date',[$fdate, $tdate])->where('status',$status)->get();

		$divhtml =  '';
		$divheadhtml =  '';
        $divheadhtml .= "<tr>
                    <th>Lead Id</th>
                    <th>Date</th>
                    <th>Mobile Number</th>
                    <th>Status</th>
                    <th>Campaign</th>
                    <th>Listname</th>
                    <th>User</th>
                    <th>Length</th>
                    </tr>";

        foreach ($dial_lists as $log) {

			$listnames = VicidialLists::select('list_name')->where('list_id',$log->list_id)->first();
			$listname =  '';
			if($listnames){ $listname =  $listnames->list_name; }

        			$divhtml .= "<tr>
                    <td>".$log->lead_id."</td>
                    <td>".$log->call_date."</td>
                    <td>".$log->phone_number."</td>
                    <td>".$log->status."</td>
                    <td>".$log->campaign_id."</td>
                    <td>".$listname."</td>
                    <td>".$log->user."</td>
                    <td>".$log->length_in_sec."</td>
                    </tr>";
        }

    echo json_encode(array("listheadhtml"=>$divheadhtml,"listhtml"=>$divhtml));

    }

    public function exportenquiries($idval,$fdate,$tdate){

      $enquiries = DB::table('opportunity')->select('id_opp')->whereBetween('date_add',[$fdate, $tdate])->where('enquiry_category',$idval)->get();

      $divhtml =  '';
      $divheadhtml =  '';
        $divheadhtml .= "
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Mobile Number</th>
                        <th>Person Identification</th>
                        <th>Invoice Number</th>
                        <th>Installment Amount</th>
                        <th>Due Amount</th>
                        <th>Payment Term</th>
                        <th>Feedback</th>
                        <th>Pay / Followup Date</th>
                        <th>Note</th>
                    </tr>";
      foreach ($enquiries as $log) {

                    $divhtml .= "<tr>";
                    $divhtml .= Enquiry::Details($log->id_opp);
                    $divhtml .= "</tr>";
        }

    echo json_encode(array("listheadhtml"=>$divheadhtml,"listhtml"=>$divhtml));

    }

    public function updatelistids(){
        //VicidialList1::updatelistids();
        return redirect('/dashboard');
    }

    public function setting(){
        $qsecs = Auth::user()->qsecs;
        $list_idss = DB::table('group_lists')->where('delete_status','0')->get();   
        return view('setting',compact('list_idss','qsecs'));
    }
    public function settingstore(Request $request){
        //print_r($request->all()); exit();
        DB::table('group_lists')->update(['active_status'=>'1']);
        foreach ($request->lists as $value) {
            DB::table('group_lists')->where('id',$value)->update(['active_status'=>'0']);
        }
        DB::table('users')->where('id',Auth::user()->id)->update(['qsecs'=>$request->qsecs]);   
        return Redirect::back();
    }

}






