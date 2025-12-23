<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\VicidialAgentLog;
use App\VicidialUser;
use App\VicidialUserLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AgentPauseController extends Controller
{
    public function index(Request $request){
        
        $fromdate = $request->input('fromdate', date('Y-m-d'));
        $todate = $request->input('todate', date('Y-m-d'));
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        
        // Get agent statistics
        $agent_log = VicidialAgentLog::join('vicidial_users', 'vicidial_agent_log.user', '=', 'vicidial_users.user')
            ->whereBetween('event_time',[$fromdate, $todate1])
            ->where('talk_sec','<','65000')
            ->where('pause_sec','<','65000')
            ->where('wait_sec','<','65000')
            ->where('dispo_sec','<','65000')
            ->where('vicidial_agent_log.status','!=',null);
        
        $agent_lists = $agent_log->select(
            'vicidial_agent_log.user',
            DB::raw('count(*) as calls'),
            DB::raw('sum(vicidial_agent_log.talk_sec) as talk_secs'),
            DB::raw('sum(vicidial_agent_log.pause_sec) as pause_secs'),
            DB::raw('sum(vicidial_agent_log.wait_sec) as wait_secs'),
            DB::raw('sum(vicidial_agent_log.dead_sec) as dead_secs'),
            DB::raw('sum(vicidial_agent_log.dispo_sec) as dispo_secs'),
            'vicidial_users.full_name',
            'vicidial_agent_log.user_group'
        )->groupBy('vicidial_agent_log.user','vicidial_users.full_name','vicidial_agent_log.user_group')
        ->get();
        
        // Get break types
        $breaks = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])
            ->select('sub_status', DB::raw('count(*) as count'))
            ->where('sub_status','!=',null)
            ->where('sub_status','!=','LAGGED')
            ->groupBy('sub_status')
            ->get();
        
        // Calculate overall statistics
        $totalAgents = $agent_lists->count();
        $totalCalls = $agent_lists->sum('calls');
        $totalTalkTime = $agent_lists->sum('talk_secs');
        $totalPauseTime = $agent_lists->sum('pause_secs');
        $totalWaitTime = $agent_lists->sum('wait_secs');
        $avgPauseTime = $totalAgents > 0 ? $totalPauseTime / $totalAgents : 0;
        
        // Prepare agent data with calculations
        $agentData = [];
        foreach($agent_lists as $agent){
            $call_time = $agent->talk_secs + $agent->pause_secs + $agent->wait_secs + $agent->dispo_secs;
            
            // Get login/logout time
            $startTime = strtotime($fromdate);
            $endTime = strtotime($todate);
            $timediff = 0;
            
            for ( $i = $startTime; $i <= $endTime; $i = $i + 86400 ) {
                $thisDate = date( 'Y-m-d', $i );
                $event_login = VicidialUserLog::where('event_date','>=',$thisDate.' 00:00:00')
                    ->where('event_date','<=',$thisDate.' 23:59:59')
                    ->where('user',$agent->user)
                    ->where('event','LOGIN')
                    ->orderBy('user_log_id','asc')
                    ->value('event_date');
                    
                $event_logout = VicidialUserLog::where('event_date','>=',$thisDate.' 00:00:00')
                    ->where('event_date','<=',$thisDate.' 23:59:59')
                    ->where('user',$agent->user)
                    ->where('event','LOGOUT')
                    ->orderBy('user_log_id','desc')
                    ->value('event_date');
                    
                if(!empty($event_login) && !empty($event_logout)){
                    $timediff += strtotime($event_logout)-strtotime($event_login);
                }  
            }
            
            $pause_time = $call_time - $agent->pause_secs;
            
            // Get break details
            $breakDetails = [];
            foreach ($breaks as $break) {
                $breaksec = VicidialAgentLog::whereBetween('event_time',[$fromdate, $todate1])
                    ->where('user',$agent->user)
                    ->where('sub_status',$break->sub_status)
                    ->sum('pause_sec');
                $breakDetails[$break->sub_status] = $breaksec;
            }
            
            // Calculate percentages
            $pausePercentage = $timediff > 0 ? ($agent->pause_secs / $timediff) * 100 : 0;
            $talkPercentage = $timediff > 0 ? ($agent->talk_secs / $timediff) * 100 : 0;
            $waitPercentage = $timediff > 0 ? ($agent->wait_secs / $timediff) * 100 : 0;
            
            $agentData[] = [
                'user' => $agent->user,
                'full_name' => $agent->full_name,
                'user_group' => $agent->user_group,
                'calls' => $agent->calls,
                'login_time' => $timediff,
                'call_time' => $call_time,
                'pause_time' => $agent->pause_secs,
                'active_time' => $pause_time,
                'talk_time' => $agent->talk_secs,
                'wait_time' => $agent->wait_secs,
                'dead_time' => $agent->dead_secs,
                'breaks' => $breakDetails,
                'pause_percentage' => round($pausePercentage, 2),
                'talk_percentage' => round($talkPercentage, 2),
                'wait_percentage' => round($waitPercentage, 2),
            ];
        }
        
        $stats = [
            'total_agents' => $totalAgents,
            'total_calls' => $totalCalls,
            'total_talk_time' => $totalTalkTime,
            'total_pause_time' => $totalPauseTime,
            'total_wait_time' => $totalWaitTime,
            'avg_pause_time' => round($avgPauseTime, 2),
        ];
        
        return view('agentpause.index', compact('fromdate', 'todate', 'agentData', 'breaks', 'stats'));
    }
}
