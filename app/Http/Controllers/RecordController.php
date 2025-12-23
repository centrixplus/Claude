<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\VicidialLog;
use App\VicidialCloserLog;
use Redirect;

class RecordController extends Controller 
{
    public function outbound($fromdate='',$todate='',$phone='All',$campaign='All'){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $dial_logs = VicidialLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','alt_dial','end_epoch')->where('length_in_sec','>','0')->whereBetween('call_date',[$fromdate, $todate1])->where('user','!=','VDCL');

        if($campaign != 'All'){
            $dial_logs = $dial_logs->where('phone_number','like',$campaign.'%');
        } 
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        } 
        else{ $phone = ''; }        
        $dial_logs = $dial_logs->get();

        $group_lists = DB::table('group_lists')->where('delete_status','0')->orderBy('name','asc')->get();

        return view('records.outbound',compact('fromdate','todate','todate1','phone','campaign','dial_logs','group_lists'));
    }

    public function inbound($fromdate='',$todate='',$phone='All',$campaign='All'){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $dial_logs = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->where('length_in_sec','>','0')->where('user','!=','VDCL')->whereBetween('call_date',[$fromdate, $todate1]);

        if($campaign != 'All'){
            $dial_logs = $dial_logs->whereIn('campaign_id',explode(",",$campaign));
        } 
        if($phone != 'All'){
            $dial_logs = $dial_logs->where('phone_number',$phone);
        } 
        else{ $phone = ''; }         
        $dial_logs = $dial_logs->get();

        $group_lists = DB::table('group_lists')->where('delete_status','0')->orderBy('name','asc')->get();

        return view('records.inbound',compact('fromdate','todate','todate1','phone','campaign','dial_logs','group_lists'));
    }

    public function evaluationlists($fromdate='',$todate='',$user='All'){
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $dial_logs = DB::table('evaluations')->whereBetween('call_date',[$fromdate, $todate1])->where('delete_status','0');
        if ($user != 'All') {
            $dial_logs = $dial_logs->where('agent',$user);
        }
        $dial_logs = $dial_logs->get();
        $hideagents = '6666,ghada,irfan,khaled,mariamf,nader,VDAD,VDCL';
        $agents = \App\VicidialUser::select('user','full_name')->whereNotIn('user',explode(",", $hideagents))->orderBy('user','asc')->get();
        return view('records.evaluations',compact('fromdate','todate','dial_logs','agents','user'));
    }


    public function evaluation($call_type='inbound',$leadid='',$end_epoch='0'){
        if ($call_type == 'inbound') {
        if ($end_epoch == '0') {
            $dial_log = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->where('lead_id',$leadid)->orderBy('call_date','desc')->first();
        }
        else{        
            $dial_log = VicidialCloserLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->where('lead_id',$leadid)->where('end_epoch',$end_epoch)->first();
        }
        }
        else{
        if ($end_epoch == '0') {
            $dial_log = VicidialLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->where('lead_id',$leadid)->orderBy('call_date','desc')->first();
        }
        else{        
            $dial_log = VicidialLog::select('lead_id','phone_number','campaign_id','list_id','call_date','status','user','length_in_sec','end_epoch')->where('lead_id',$leadid)->where('end_epoch',$end_epoch)->first();
        }
        }
        $types = DB::table('evaluations_type')->where('delete_status','0')->orderBy('id','asc')->get();
        $evaluation = DB::table('evaluations')->where('lead_id',$leadid)->where('delete_status','0')->first();
        //print_r($evaluation); exit();
        return view('records.evaluate',compact('dial_log','types','call_type','leadid','evaluation'));
    }

    public function evaluationexport($id=''){
        $evaluation = DB::table('evaluations')->where('id',$id)->where('delete_status','0')->first();
        $types = DB::table('evaluations_type')->where('delete_status','0')->orderBy('id','asc')->get();
        return view('records.export',compact('evaluation','types'));
    }

    public function evaluationstore(Request $request)
    {
        //print_r($request->all()); exit();
        if ($request->editid == 0) {
            DB::table('evaluations')->insert(['evaluator' => $request->evaluator, 'agent' => $request->agent, 'call_date' => $request->call_date, 'mobile' => $request->mobile, 'call_type' => $request->call_type, 'lead_id' => $request->leadid, 'field1' => $request->field1, 'field2' => $request->field2, 'field3' => $request->field3, 'field4' => $request->field4, 'field5' => $request->field5, 'field6' => $request->field6, 'field7' => $request->field7, 'field8' => $request->field8, 'field9' => $request->field9, 'field10' => $request->field10, 'field11' => $request->field11, 'field12' => $request->field12, 'field13' => $request->field13, 'field14' => $request->field14, 'field15' => $request->field15, 'field16' => $request->field16, 'field1d' => $request->field1d, 'field2d' => $request->field2d, 'field3d' => $request->field3d, 'field4d' => $request->field4d, 'field5d' => $request->field5d, 'field6d' => $request->field6d, 'field7d' => $request->field7d, 'field8d' => $request->field8d, 'field9d' => $request->field9d, 'field10d' => $request->field10d, 'field11d' => $request->field11d, 'field12d' => $request->field12d, 'field13d' => $request->field13d, 'field14d' => $request->field14d, 'field15d' => $request->field15d, 'field16d' => $request->field16d, 'open_score' => $request->open_score, 'knw_score' => $request->knw_score, 'close_score' => $request->close_score, 'overall_score' => $request->overall_score]);
        }
        else{
            DB::table('evaluations')->where('id',$request->editid)->update(['evaluator' => $request->evaluator, 'agent' => $request->agent, 'mobile' => $request->mobile, 'call_type' => $request->call_type, 'lead_id' => $request->leadid, 'field1' => $request->field1, 'field2' => $request->field2, 'field3' => $request->field3, 'field4' => $request->field4, 'field5' => $request->field5, 'field6' => $request->field6, 'field7' => $request->field7, 'field8' => $request->field8, 'field9' => $request->field9, 'field10' => $request->field10, 'field11' => $request->field11, 'field12' => $request->field12, 'field13' => $request->field13, 'field14' => $request->field14, 'field15' => $request->field15, 'field16' => $request->field16, 'field1d' => $request->field1d, 'field2d' => $request->field2d, 'field3d' => $request->field3d, 'field4d' => $request->field4d, 'field5d' => $request->field5d, 'field6d' => $request->field6d, 'field7d' => $request->field7d, 'field8d' => $request->field8d, 'field9d' => $request->field9d, 'field10d' => $request->field10d, 'field11d' => $request->field11d, 'field12d' => $request->field12d, 'field13d' => $request->field13d, 'field14d' => $request->field14d, 'field15d' => $request->field15d, 'field16d' => $request->field16d, 'open_score' => $request->open_score, 'knw_score' => $request->knw_score, 'close_score' => $request->close_score, 'overall_score' => $request->overall_score]);

        }
        return Redirect::back()->with('msg', 'Agent Details Added');
    }
}
