<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\Enquiry;
use App\VicidialList1;

class EnquiryController extends Controller
{
    public function projectadd(){

        $list_idss = DB::table('group_lists')->where('delete_status','0')->get();  
        return view('extras.projectadd',compact('list_idss'));
    }

    public function projectstore(Request $request)
    {
        $ingroups = implode(",", $request->ingroups);
        DB::table('group_lists')->insert(['name'=>$request->name,'ingroups'=>$ingroups,'extension'=>$request->extension,'key'=>$request->key]);
        return redirect('/project_add');
    }

    public function changestatus($id,$status){
        DB::table('group_lists')->where('id',$id)->update(['active_status'=>$status]);
        return redirect('/project_add');
    }

    public function index($fromdate='',$todate='',$listid='All',$category='All',$project_id='All'){

		if (empty($fromdate) && empty($todate)){
		    $fromdate = date('Y-m-d');
		    $todate = date('Y-m-d');
		}
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        //if($fromdate == date('Y-m-d')){ $this->updatechassis(); }

        $enquiries = Enquiry::whereBetween('created_at',[$fromdate, $todate1]); 
    	
        if($listid != 'All'){ $enquiries = $enquiries->where('listid',$listid); }      
        if($category != 'All'){ $enquiries = $enquiries->where('category_id',$category); }
        if($project_id != 'All'){ $enquiries = $enquiries->where('project_id',$project_id); }

        $enquiries= $enquiries->get();
        $enquirylists = DB::table('enquiry_categories')->orderBy('category_type','asc')->get();
        $group_lists = DB::table('group_lists')->where('delete_status','0')->orderBy('name','asc')->get();

    	return view('lists.enquiry',compact('fromdate','todate','todate1','listid','category','enquiries','enquirylists','group_lists','project_id'));
    }

    public function appointments($fromdate='',$todate='',$campaign='All',$listid='All',$agentid='All',$category='All',$apptab='All'){

        $this->updatevin();
        exit();

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        //if($fromdate == date('Y-m-d')){ $this->updatechassis(); }

        $enquiries = DB::table('opportunity')->select('id_opp','first_name','last_name','mobile_number','id_list','id_agent','enquiry_category','enquiry_subcategory2','enquiry_subcategory3','enquiry_subcategory','description','campaign_id','date_add','appointment_booked','date_add','id_agent','id_process_lead')->whereBetween('date_add',[$fromdate, $todate1])->where('appointment_booked','Yes')->get();

        return view('appointments',compact('fromdate','todate','todate1','enquiries'));
    }

    public function updatevin(){
        $fromdate = date('Y-01-01');
        $todate = date('Y-m-d');
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $enquiries = DB::table('opportunity')->select('id_opp','id_vehicle')->where('chassis',null)->whereBetween('date_add',[$fromdate, $todate1])->get();
        foreach ($enquiries as $key => $value) {
            $chassis = Enquiry::FindVin($value->id_vehicle);
            echo $chassis." - ".$value->id_vehicle."<br>";
            DB::table('opportunity')->where('id_opp',$value->id_opp)->update(['chassis'=>$chassis]);
        }
    }

    public function wip($fromdate='',$todate='',$listid='All'){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        //if($fromdate == date('Y-m-d')){ $this->updatechassis(); }

        $wip_details = DB::table('wip_details')->whereBetween('created_at',[$fromdate, $todate1])->get();

        return view('lists.wip',compact('fromdate','todate','todate1','wip_details'));
    }

    public function updatechassis(){

        $inquiries = DB::table('opportunity')->select('id_opp','id_vehicle')->where('id_opp','>','54569')->where('id_vehicle','!=',null)->where('chassis_id','!=',null)->orderBy('id_opp','desc')->get(); 
        foreach ($inquiries as $inq) {
            $vehicle = MKvehic::select('chassis')->where('magic',$inq->id_vehicle)->first();
        
            if($vehicle){
                DB::table('opportunity')->where('id_opp',$inq->id_opp)->update(['chassis_id'=>$vehicle->chassis]);
            }
        }
    }

    public function block($fromdate='',$todate=''){

        if (empty($fromdate) && empty($todate)){
            $fromdate = date('Y-m-d');
            $todate = date('Y-m-d');
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));

        $blocklists = DB::table('blocked_lists')->where('delete_status','0')->get();

        return view('lists.blocklist',compact('fromdate','todate','todate1','blocklists'));
    }

    public function removeblock($blockid){
       // echo $blockid; exit();
        DB::table('blocked_lists')->where('id',$blockid)->delete();

        return redirect('/blocklist');
    }


    public function enqtest(){
        $mstatus = 'DROP,NANQUE';
        $query1 = \App\VicidialCloserLog::select('vicidial_closer_log.phone_number','vicidial_closer_log.status','vicidial_closer_log.call_date')
        ->where('call_date','>',date("Y-m-d 00:00:00"))
        ->whereIn('status',explode(",", $mstatus));

        $query2 = \App\VicidialLog::
        where('vicidial_log.call_date','>',date("Y-m-d 00:00:00"))
        ->where('vicidial_log.length_in_sec','>',0)
        ->select('vicidial_log.phone_number','vicidial_log.status','vicidial_log.call_date');

        $query3 = \App\VicidialCloserLog::
        where('vicidial_closer_log.call_date','>',date("Y-m-d 00:00:00"))
        ->where('vicidial_closer_log.status','!=','DROP')
        ->select('vicidial_closer_log.phone_number','vicidial_closer_log.status','vicidial_closer_log.call_date');

        $results = $query1->union($query2)->union($query3)->get();
        echo count($results).'<br>';
        echo "<pre>"; print_r($results); echo "</pre>";
    }


}








