<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\VicidialAgentLog; 
use App\VicidialUsers;
use App\VicidialUser;
use App\VicidialUserLog;
use App\VicidialCloserLog;
use App\VicidialLog;
use App\Average;
use Carbon\Carbon;
use Auth;
use Redirect;

class AgentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index($fromdate='',$todate='',$campaign='All'){

		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d');
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $divhtml = '';
        $divhtml1 = '';
        $divhtml1head = '';

        $agent_log = VicidialAgentLog::join('vicidial_users', 'vicidial_agent_log.user', '=', 'vicidial_users.user')->whereBetween('event_time',[$fromdate, $todate1])->where('talk_sec','<','65000')->where('pause_sec','<','65000')->where('wait_sec','<','65000')->where('dispo_sec','<','65000');
        if($campaign != 'All'){
            $agent_log = $agent_log->where('vicidial_agent_log.user_group',$campaign);
        } 
        $agent_lists = $agent_log->select('vicidial_agent_log.user', DB::raw('count(*) as calls'), DB::raw('sum(vicidial_agent_log.talk_sec) as talk_secs'), DB::raw('sum(vicidial_agent_log.pause_sec) as pause_secs'), DB::raw('sum(vicidial_agent_log.wait_sec) as wait_secs'), DB::raw('sum(vicidial_agent_log.dead_sec) as dead_secs'))->addSelect('vicidial_users.full_name','vicidial_agent_log.user_group')->groupBy('vicidial_agent_log.user','vicidial_users.full_name')->get();

        $breaks = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])->select('sub_status', DB::raw('count(*) as count'))->where('sub_status','!=',null)->where('sub_status','!=','LAGGED')->groupBy('sub_status')->get();

        foreach ($breaks as $break) {
            $divhtml1head .= '<th>'.VicidialAgentLog::Status($break->sub_status).'</th>';
        }

        foreach($agent_lists as $agent){

        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);

        $timediff = 0;
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
        $thisDate = date( 'Y-m-d', $i );
        $event_login =VicidialUserLog::Login($thisDate,$agent->user);
        $event_logout =VicidialUserLog::Logout($thisDate,$agent->user);
        if(!empty($event_login) && !empty($event_logout)){
                $timediff += strtotime($event_logout)-strtotime($event_login);
        }  
        }  

        $ainbound = VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('user',$agent->user)->count();
        $aoutbound = VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('user',$agent->user)->count();
        $totalcalls = $ainbound+$aoutbound;
                  $call_time = $agent->talk_secs+$agent->pause_secs+$agent->wait_secs+$agent->dispo_secs;
                  $talk_avg = Average::MathZDC($agent->talk_secs,$agent->calls);
                  $divhtml .= '<tr>';
                    $divhtml .= '<td>'.$agent->full_name.'</td>';
                    $divhtml .= '<td>'.$totalcalls.'</td>';
                    $divhtml .= '<td>'.$ainbound.'</td>';
                    $divhtml .= '<td>'.$aoutbound.'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($timediff).'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($call_time).'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($agent->pause_secs).'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($agent->wait_secs).'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($agent->talk_secs).'</td>';
                    $divhtml .= '<td>'.gmdate("H:i:s", $talk_avg).'</td>';
                    $divhtml .= '<td>'.Average::toMinutes($agent->dead_secs).'</td>';
                  $divhtml .= '</tr>';

				$agntdays = VicidialAgentLog::select('event_time','user')->whereBetween('event_time',[$fromdate, $todate1])->where('user',$agent->user)->orderBy('event_time')->get()->groupBy(function ($val) {
				return Carbon::parse($val->event_time)->format('d');
				});

                $pause_time = $call_time-$agent->pause_secs;
				$divhtml1 .= '<tr class="">';
				$divhtml1 .= '<td>'.$agent->full_name.'</td>';
				$divhtml1 .= '<td>'.count($agntdays).'</td>';
                $divhtml1 .= '<td>'.Average::toMinutes($timediff).'</td>';
				$divhtml1 .= '<td>'.Average::toMinutes($call_time).'</td>';
				$divhtml1 .= '<td>'.Average::toMinutes($agent->pause_secs).'</td>';
				$divhtml1 .= '<td>'.Average::toMinutes($pause_time).'</td>';

			    foreach ($breaks as $break) {
			        $breaksec = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])->where('user',$agent->user)->where('sub_status',$break->sub_status)->sum('pause_sec');
			        $divhtml1 .= '<td>'.Average::toMinutes($breaksec).'</td>';
			    }
                  $divhtml1 .= '</tr>';
        }

        //print_r($divhtml1head); exit();

    	return view('agent.index',compact('fromdate','todate','todate1','campaign','divhtml','divhtml1head','divhtml1'));
    }

    public function time($fromdate='',$todate='',$campaign='All'){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $divhtml = '';
        $divhtml1 = '';
        $divhtml1head = '';

        $fromdatetime = $fromdate.' 00:00:00';
        $todatetime = $todate.' 23:59:59';
        $agent_log = VicidialAgentLog::join('vicidial_users', 'vicidial_agent_log.user', '=', 'vicidial_users.user')->whereBetween('event_time',[$fromdatetime, $todatetime]);
        if($campaign != 'All'){
            $agent_log = $agent_log->where('vicidial_agent_log.user_group',$campaign);
        } 
        $agent_lists = $agent_log->select('vicidial_agent_log.user', DB::raw('count(*) as calls'), DB::raw('sum(vicidial_agent_log.talk_sec) as talk_secs'), DB::raw('sum(vicidial_agent_log.pause_sec) as pause_secs'), DB::raw('sum(vicidial_agent_log.wait_sec) as wait_secs'), DB::raw('sum(vicidial_agent_log.dead_sec) as dead_secs'))->addSelect('vicidial_users.full_name','vicidial_agent_log.user_group')->groupBy('vicidial_agent_log.user','vicidial_users.full_name')->get();

        foreach($agent_lists as $agent){

        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);

        $timediff = 0;
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
        $thisDate = date( 'Y-m-d', $i );
        $event_login =VicidialUserLog::Login($thisDate,$agent->user);
        $event_logout =VicidialUserLog::Logout($thisDate,$agent->user);
        if(!empty($event_login) && !empty($event_logout)){
                $timediff += strtotime($event_logout)-strtotime($event_login);
        }  
        }  
              $call_time = $agent->talk_secs+$agent->pause_secs+$agent->wait_secs+$agent->dispo_secs;
              $talk_avg = Average::MathZDC($agent->talk_secs,$agent->calls);
              $pause_avg = Average::MathZDC($agent->pause_secs,$agent->calls);
              $wait_avg = Average::MathZDC($agent->wait_secs,$agent->calls);
              $dead_avg = Average::MathZDC($agent->dead_secs,$agent->calls);
              $divhtml .= '<tr>';
                $divhtml .= '<td>'.$agent->full_name.'</td>';
                $divhtml .= '<td>'.$agent->calls.'</td>';
                $divhtml .= '<td>'.Average::toMinutes($timediff).'</td>';
                $divhtml .= '<td>'.Average::toMinutes($call_time).'</td>';
                $divhtml .= '<td>'.Average::toMinutes($agent->pause_secs).'</td>';
                $divhtml .= '<td>'.gmdate("H:i:s", $pause_avg).'</td>';
                $divhtml .= '<td>'.Average::toMinutes($agent->wait_secs).'</td>';
                $divhtml .= '<td>'.gmdate("H:i:s", $wait_avg).'</td>';
                $divhtml .= '<td>'.Average::toMinutes($agent->talk_secs).'</td>';
                $divhtml .= '<td>'.gmdate("H:i:s", $talk_avg).'</td>';
                $divhtml .= '<td>'.Average::toMinutes($agent->dead_secs).'</td>';
                $divhtml .= '<td>'.gmdate("H:i:s", $dead_avg).'</td>';
              $divhtml .= '</tr>';

      }

        return view('agent.time',compact('fromdate','todate','todate1','campaign','divhtml'));
    }

    public function userlogs($fromdate='',$todate='',$user='All'){
        $divhtml = '';
        $agentname = '';
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        
        $hideagents = '6666,ghada,irfan,khaled,mariamf,nader,VDAD,VDCL';
        $agents = VicidialUser::select('user','full_name')->whereNotIn('user',explode(",", $hideagents))->orderBy('user','asc')->get();

        if ($user != 'All') {
        $agent_name = VicidialUser::select('full_name')->where('user',$user)->first();
        if ($agent_name) {
            $agentname = $agent_name->full_name;
        }

        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);

        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
        $event_login = '';
        $event_logout = '';
        $logdiff = '';
        $timediff = 0;
            $thisDate = date( 'Y-m-d', $i );
            $timediff = 0;
            $event_login =VicidialUserLog::Login($thisDate,$user);
            $event_logout =VicidialUserLog::Logout($thisDate,$user);
            if(!empty($event_login) && !empty($event_logout)){
                    $timediff = strtotime($event_logout)-strtotime($event_login);
                    $logdiff =Average::toMinutes($timediff);
            }  
            
            $fromdatetime = $thisDate.' 00:00:00';
            $todatetime = $thisDate.' 23:59:59';
            $mstatus = 'DROP,NANQUE';
            $ainbound = VicidialCloserLog::whereBetween('call_date',[$fromdatetime, $todatetime])->whereNotIn('status',explode(",", $mstatus))->where('user',$user)->count();
            $aoutbound = VicidialLog::whereBetween('call_date',[$fromdatetime, $todatetime])->where('length_in_sec','!=','0')->where('user',$user)->count();  


            $break_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('pause_sec')->where('sub_status','!=',null)->where('sub_status','!=','LAGGED')->where('user',$user)->sum('pause_sec');
            $dead_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('dead_sec')->where('user',$user)->sum('dead_sec');
            $talk_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('talk_sec')->where('user',$user)->sum('talk_sec');
            $pause_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('pause_sec')->where('user',$user)->sum('pause_sec');
            $dispo_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('dispo_sec')->where('user',$user)->sum('dispo_sec');
            $wait_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('wait_sec')->where('user',$user)->sum('wait_sec');

            $call_time = VicidialLog::whereBetween('call_date',[$fromdatetime, $todatetime])->where('user',$user)->sum('length_in_sec');
            $queue_seconds = VicidialCloserLog::whereBetween('call_date',[$fromdatetime, $todatetime])->where('user',$user)->sum('queue_seconds');
            $sla_seconds = VicidialCloserLog::whereBetween('call_date',[$fromdatetime, $todatetime])->where('user',$user)->where('queue_seconds','<=',Auth::user()->qsecs)->sum('queue_seconds');

            $divhtml .= '<tr>';
            $divhtml .= '<td><b>'.$thisDate.'</b></td>';
            $divhtml .= '<td>'.$event_login.'</td>';
            $divhtml .= '<td>'.$event_logout.'</td>';
            $divhtml .= '<td '.VicidialAgentLog::classname($timediff,28800).'>'.$logdiff.'</td>';
            $divhtml .= '<td>'.Average::toMinutes($talk_secs).'</td>';
            $divhtml .= '<td>'.Average::toMinutes($wait_secs).'</td>';
            $divhtml .= '<td>'.Average::toMinutes($break_secs).'</td>';
            $divhtml .= '<td>'.Average::toMinutes($pause_secs).'</td>';
            $divhtml .= '<td>'.Average::toMinutes($dispo_secs).'</td>';
            $divhtml .= '<td>'.Average::toMinutes($dead_secs).'</td>';
            $divhtml .= '</tr>';
        }
        }

        return view('agent.userlogs',compact('fromdate','todate','todate1','user','agents','divhtml','agentname'));



    }

    public function kpilogs($fromdate='',$todate='',$user='All'){
        $divhtml = '';
        $agentname = '';
        $agentlogs = '';
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        
        $hideagents = '6666,ghada,irfan,khaled,mariamf,nader,VDAD,VDCL';
        $agents = VicidialUser::select('user','full_name')->whereNotIn('user',explode(",", $hideagents))->orderBy('user','asc')->get();

        if ($user != 'All') {
        $agent_name = VicidialUser::select('full_name')->where('user',$user)->first();
        if ($agent_name) {
            $agentname = $agent_name->full_name;
        }

        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);

        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
        $event_login = '';
        $event_logout = '';
        $logdiff = '';
        $timediff = 0;
            $thisDate = date( 'Y-m-d', $i );
            $timediff = 0;
            $event_login =VicidialUserLog::Login($thisDate,$user);
            $event_logout =VicidialUserLog::Logout($thisDate,$user);
            if(!empty($event_login) && !empty($event_logout)){
                    $timediff = strtotime($event_logout)-strtotime($event_login);
                    $logdiff =Average::toMinutes($timediff);
            }  
            
            $fromdatetime = $thisDate.' 00:00:00';
            $todatetime = $thisDate.' 23:59:59';

            $answercalls = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->where('user',$user)->where('sub_status','!=',null)->where('talk_sec','>','0')->count();  

            $talk_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('talk_sec')->where('user',$user)->where('sub_status','!=',null)->sum('talk_sec');
            $pause_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('pause_sec')->where('user',$user)->where('sub_status','!=',null)->sum('pause_sec');
            $dead_secs = VicidialAgentLog::whereBetween('event_time',[$fromdatetime, $todatetime])->select('dead_sec')->where('user',$user)->where('sub_status','!=',null)->sum('dead_sec');
            // print_r($pause_secs); exit();

            $totalper = '0';
            $talkper = '0';
            $pauseper = '0';
            $deadper = '0';
            $talksecavg = '0';


            if ($answercalls > 0) {
                if (Auth::user()->totaltime <= $timediff) { $totalper = '25'; }
                $talksecavg = $talk_secs/$answercalls;
                if (Auth::user()->talktime >= $talksecavg) { $talkper = '25'; }
                if (Auth::user()->pausetime >= $pause_secs) { $pauseper = '25'; }
                if (Auth::user()->deadtime >= $dead_secs) { $deadper = '25'; }
            }


            $already = DB::table('agent_settings')->where('date',$thisDate)->where('user',$user)->count();
            if ($already == 0) {
                DB::table('agent_settings')->insert(['user'=>$user, 'date'=>$thisDate, 'login'=>$event_login, 'logout'=>$event_logout, 'totalsec'=>$timediff, 'totalper'=>$totalper, 'talksec'=>$talksecavg, 'talkper'=>$talkper, 'calls'=>$answercalls, 'pausesec'=>$pause_secs, 'pauseper'=>$pauseper, 'deadsec'=>$dead_secs, 'deadper'=>$deadper]);
            }
            else{
                DB::table('agent_settings')->where('date',$thisDate)->where('edited','0')->where('user',$user)->update(['user'=>$user, 'date'=>$thisDate, 'login'=>$event_login, 'logout'=>$event_logout, 'totalsec'=>$timediff, 'totalper'=>$totalper, 'talksec'=>$talksecavg, 'talkper'=>$talkper, 'calls'=>$answercalls, 'pausesec'=>$pause_secs, 'pauseper'=>$pauseper, 'deadsec'=>$dead_secs, 'deadper'=>$deadper]);
            }
        }

        $agentlogs = DB::table('agent_settings')->whereBetween('date',[$fromdate, $todate1])->where('user',$user)->get();

        }

        return view('agent.kpi',compact('fromdate','todate','todate1','user','agents','agentlogs','agentname'));
    }

    public function pause($fromdate='',$todate=''){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $divhtml = '';
        $divhtml1 = '';
        $divhtml1head = '';

        $agent_log = VicidialAgentLog::join('vicidial_users', 'vicidial_agent_log.user', '=', 'vicidial_users.user')->whereBetween('event_time',[$fromdate, $todate1])->where('talk_sec','<','65000')->where('pause_sec','<','65000')->where('wait_sec','<','65000')->where('dispo_sec','<','65000')->where('vicidial_agent_log.status','!=',null);
        $agent_lists = $agent_log->select('vicidial_agent_log.user', DB::raw('count(*) as calls'), DB::raw('sum(vicidial_agent_log.talk_sec) as talk_secs'), DB::raw('sum(vicidial_agent_log.pause_sec) as pause_secs'), DB::raw('sum(vicidial_agent_log.wait_sec) as wait_secs'), DB::raw('sum(vicidial_agent_log.dead_sec) as dead_secs'))->addSelect('vicidial_users.full_name','vicidial_agent_log.user_group')->groupBy('vicidial_agent_log.user','vicidial_users.full_name')->get();

        $breaks = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])->select('sub_status', DB::raw('count(*) as count'))->where('sub_status','!=',null)->where('sub_status','!=','LAGGED')->groupBy('sub_status')->get();

        foreach ($breaks as $break) {
            $divhtml1head .= '<th>'.VicidialAgentLog::Status($break->sub_status).'</th>';
        }

        foreach($agent_lists as $agent){

        $startTime = strtotime($fromdate);
        $endTime = strtotime($todate);
        $call_time = $agent->talk_secs+$agent->pause_secs+$agent->wait_secs+$agent->dispo_secs;

        $agntdays = VicidialAgentLog::select('event_time','user')->whereBetween('event_time',[$fromdate, $todate1])->where('user',$agent->user)->orderBy('event_time')->get()->groupBy(function ($val) {
                return Carbon::parse($val->event_time)->format('d');
                });
        $timediff = 0;
        for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
        $thisDate = date( 'Y-m-d', $i );
        $event_login =VicidialUserLog::Login($thisDate,$agent->user);
        $event_logout =VicidialUserLog::Logout($thisDate,$agent->user);
        if(!empty($event_login) && !empty($event_logout)){
                $timediff += strtotime($event_logout)-strtotime($event_login);
        }  
        }  

        $pause_time = $call_time-$agent->pause_secs;
        $divhtml1 .= '<tr class="">';
        $divhtml1 .= '<td>'.$agent->full_name.'</td>';
        $divhtml1 .= '<td>'.Average::toMinutes($timediff).'</td>';
        $divhtml1 .= '<td>'.Average::toMinutes($call_time).'</td>';
        $divhtml1 .= '<td>'.Average::toMinutes($agent->pause_secs).'</td>';
        $divhtml1 .= '<td>'.Average::toMinutes($pause_time).'</td>';

        foreach ($breaks as $break) {
            $breaksec = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])->where('user',$agent->user)->where('sub_status',$break->sub_status)->sum('pause_sec');
            $divhtml1 .= '<td>'.Average::toMinutes($breaksec).'</td>';
        }
          $divhtml1 .= '</tr>';
        }

        //print_r($divhtml1head); exit();

        return view('agent.pause',compact('fromdate','todate','todate1','divhtml','divhtml1head','divhtml1'));
    }

    public function getagentkpilogs($id){
        $agentlog = DB::table('agent_settings')->where('id',$id)->first();
        echo json_encode(array("agentlog"=>$agentlog));
    }

    public function kpilogsupdate(Request $request){
        $id = $request->editid;
        if ($id > 0) {
            DB::table('agent_settings')->where('id',$id)->update(['totalper'=>$request->totalper, 'talkper'=>$request->talkper, 'pauseper'=>$request->pauseper, 'deadper'=>$request->deadper, 'edited'=>'1']);
        }
        return Redirect::back()->with('msg', 'Agent Details Added');
    }

    public function getagentlogs($date,$user){
        $ftime = $date.' 00:00:00';
        $ttime = $date.' 23:59:59';
        $divhtml = '';
        $lists = VicidialUserLog::select('event_date','event','user')->whereBetween('event_date',[$ftime, $ttime])->where('user',$user)->orderBy('user_log_id','asc')->get();
        foreach ($lists as $key => $value) {
            $divhtml .= '<tr><td>'.$value->event_date.'</td><td>'.$value->event.'</td></tr>';
        }
        echo json_encode(array("divhtml"=>$divhtml));
    }

    public function agentschedule($fromdate='',$todate='',$user='All'){
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $hideagents = '6666,ghada,irfan,khaled,mariamf,nader,VDAD,VDCL';
        $agents = VicidialUser::select('user','full_name')->whereNotIn('user',explode(",", $hideagents))->orderBy('user','asc')->get();

        $agent_schedulelists = DB::table('agent_schedulelists')->whereBetween('date',[$fromdate, $todate1])->where('delete_status','0');

        if ($user != 'All') {
            $agent_schedulelists = $agent_schedulelists->where('agent_id',$user);
        }
        $agent_schedulelists = $agent_schedulelists->get();

        $agent_schedules = DB::table('agent_schedules')->where('delete_status','0')->get();
        //print_r($agent_schedulelists); exit();
        return view('agent.agentschedule',compact('agents','fromdate','todate','user','agent_schedules','agent_schedulelists'));
    }

    public function agentschedulestore(Request $request){
        //print_r($request->all()); exit();

        $agent_schedule = DB::table('agent_schedules')->where('id',$request->shiftid)->first();

        if (!empty($agent_schedule) && !empty($request->agents)) {
        foreach($request->agents as $agnt){
            $fname = VicidialUser::FindName($agnt);

            $startTime = strtotime($request->fromdate);
            $endTime = strtotime($request->todate);

            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {

            $thisDate = date( 'Y-m-d', $i );
            DB::table('agent_schedulelists')->where('agent_id',$agnt)->where('date',$thisDate)->update(['delete_status'=>'1']);
            DB::table('agent_schedulelists')->insert(['schedule_id'=>$request->shiftid,'schedule_name'=>$agent_schedule->name,'starttime'=>$agent_schedule->starttime,'endtime'=>$agent_schedule->endtime,'date'=>$thisDate,'agent_id'=>$agnt,'agent_name'=>$fname,'created_at'=>date("Y-m-d H:i:s"),'created_by'=>Auth::user()->id]);
            }
        }
        }
        return Redirect::back()->with('msg', 'Agent Details Added');
    }
    public function agentscheduledelete($id){
            DB::table('agent_schedulelists')->where('id',$id)->update(['delete_status'=>'1']);
        return Redirect::back()->with('msg', 'Agent Details Deleted');
    }
}
