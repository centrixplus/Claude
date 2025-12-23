<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Auth;
use Session;
use App\VicidialList;
use App\VicidialList1;
use App\VicidialLists;
use App\VicidialLists1;
use App\User;
use App\VicidialLog;
use App\VicidialCloserLog;
use App\VicidialHopper; 

class LeadsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }
    
    public function index($fromdate='',$todate='',$action='search',$listid='All',$status='All',$datetype='1',$batchno='All')
    {
		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d');
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        // PERFORMANCE FIX: Disabled expensive operation - move to scheduled task
        // VicidialList1::updatelists();

        // PERFORMANCE FIX: Added eager loading to prevent N+1 queries
        $dial_lists = VicidialList::with('vicidialList')
            ->select('lead_id','entry_date','modify_date','list_id','status','phone_number','user','called_count','batchno','vendor_lead_code')
            ->where('lead_id','>','0');

        if($datetype != '1'){
            $date_type = 'entry_date';
        }
        else{
            $date_type = 'modify_date';
        }
            $dial_lists = $dial_lists->whereBetween($date_type,[$fromdate, $todate1]);

        if($listid != 'All'){
            $dial_lists = $dial_lists->where('list_id',$listid);
        }
        if($status != 'All'){
            $dial_lists = $dial_lists->whereIn('status',explode(",",$status)); 
        }
        if($batchno != 'All'){
            $dial_lists = $dial_lists->whereIn('batchno',explode(",",$batchno)); 
        }

        // if($action == 'clear'){
        //     $lilog = $dial_lists->count()." records cleared";
        //     $clear_lists = $dial_lists->get();
        //     foreach ($clear_lists as $clr) {
        //     DB::table('clear_leads')->insert(['lead_id'=>$clr->lead_id,'entry_date'=>$clr->entry_date,'modify_date'=>$clr->modify_date,'list_id'=>$clr->list_id,'status'=>$clr->status,'phone_number'=>$clr->phone_number,'user'=>$clr->user,'called_count'=>$clr->called_count,'batchno'=>$clr->batchno,'vin'=>$clr->vendor_lead_code,'created_at' => date("Y-m-d H:i:s")]);
        //     }
        //     $dial_lists->delete();
        //     DB::table('lists_log')->insert(['log' => $lilog,'listid' => $listid,'userid' => Auth::user()->id]);
        // }
        // else if($action == 'reset'){
        //     $lilog = $dial_lists->count()." records resetted";
        //     $dial_lists->where('status','!=','Answer')->update(['called_since_last_reset'=>'N','status'=>'NEW']);
        //     DB::table('lists_log')->insert(['log' => $lilog,'listid' => $listid,'userid' => Auth::user()->id]);
        // }

        // PERFORMANCE FIX: Added pagination to limit records per page (100 records)
        $dial_lists= $dial_lists->paginate(100);
        //exit();

        $batches = VicidialList::whereBetween($date_type,[$fromdate, $todate1])->where('lead_id','>','0')->where('batchno','!=','')->select('batchno', DB::raw('count(*) as batches'))->groupBy('batchno')->get();

        return view('lists.index',compact('fromdate','todate','todate1','status','listid','dial_lists','datetype','batchno','batches'));
    }
    
    public function shiftlist($fromdate='',$todate='',$action='search',$listid='All',$shiftlistid='0',$status='All',$datetype='1')
    {
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $this->updatelists();
        
        $dial_lists = VicidialList::select('lead_id','entry_date','modify_date','list_id','status','phone_number','user','called_count')->where('lead_id','>','0');

        if($datetype != '1'){
            $dial_lists = $dial_lists->whereBetween('entry_date',[$fromdate, $todate1]);
        }
        else{
            $dial_lists = $dial_lists->whereBetween('modify_date',[$fromdate, $todate1]);
        }

        if($listid != 'All'){
            $dial_lists = $dial_lists->where('list_id',$listid);
        }
        if($status != 'All'){
            $dial_lists = $dial_lists->whereIn('status',explode(",",$status)); 
        }
        if($action == 'shift'){
            $lilog = $dial_lists->count()." records Shifted";
            $dial_lists->where('status','!=','Answer')->update(['called_since_last_reset'=>'N','list_id'=>$shiftlistid,'status'=>'NEW']);
            DB::table('lists_log')->insert(['log' => $lilog,'userid' => Auth::user()->id]);
        }

        $dial_lists= $dial_lists->get();
        //exit();

        return view('lists.shift',compact('fromdate','todate','todate1','status','listid','dial_lists','datetype'));
    }
    public function status($campaign='All',$status='All')
    {
        $lists = VicidialLists::select('list_id','list_name','campaign_id','list_description','active')->where('list_id','>','0');
        if($campaign != 'All'){
            $lists = $lists->where('campaign_id',$campaign);
        }
        if($status != 'All'){
            $lists = $lists->where('active',$status);
        }
        $lists= $lists->get();
        return view('lists.status',compact('campaign','status','lists'));
    }
    
    public function outbound($fromdate='',$todate='')
    {
        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $list_idss = VicidialLists::select('list_id','list_name')->get();

        return view('lists.outbound',compact('fromdate','todate','todate1','list_idss'));
    }

    public function addnewlist(Request $request)
    {
        $user = '6666';
        $pass = 'XHJqwLhGYX';
        $source = strtotime(date("Y-m-d"));
        $list_id = $request->listid;
        $list_name = $request->listname;
        $campaign_id = $request->campaign;

        $response = 'List Not Added';
        $alredylist = VicidialLists1::where('list_id',$list_id)->count();
        if ($alredylist == '0') {
            VicidialLists1::insert(['list_id'=>$list_id,'list_name'=>$list_name,'campaign_id'=>$campaign_id,'list_description'=>$request->list_description,'active'=>'N','expiration_date'=>'2099-12-31']);
            $response = 'List Added Successfully';
            VicidialList1::updatelistids();
        }
        else{
            $response = 'List Already Exists';
        }

        return redirect('/leadstatus')->with('alert', $response);
    }

    public function changestatus($id,$status)
    {
    	if ($status == 'Y') { $status='N'; }
    	else if ($status == 'N') { $status='Y'; }
        if ($status == 'N') {
            VicidialHopper::where('list_id',$id)->delete();
        }
        VicidialLists::where('list_id',$id)->update(['active'=>$status]);
        return redirect('/leadstatus');
    }
    
    public function updatelists()
    {
        VicidialList1::updatelists();
    }
}







