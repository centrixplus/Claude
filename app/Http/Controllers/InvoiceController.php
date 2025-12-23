<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        $agents = DB::table('agent_invoices')->where('delete_status','0')->get();
        $settings = DB::table('agent_invoice_settings')->where('delete_status','0')->first();

        return view('agentinv',compact('agents','settings'));
    }

    public function store(Request $request)
    {
        //print_r($request->all()); exit();
        $end_date = $request->end_date;
        if ($request->status == 'Active') {
        	$end_date = null;
        }
        if ($request->idval > 0) {
        DB::table('agent_invoices')->where('id',$request->idval)->update(['name'=>$request->name,'start_date'=>$request->start_date,'end_date'=>$end_date,'status'=>$request->status]);
        }
        else{

        DB::table('agent_invoices')->insert(['name'=>$request->name,'start_date'=>$request->start_date,'end_date'=>$end_date,'status'=>$request->status]);
        }

        return redirect('/agentinv/update');
    }

    public function indexinv()
    {
        $agents = DB::table('agent_invoices')->where('delete_status','0')->get();
        $settings = DB::table('agent_invoice_settings')->where('delete_status','0')->first();
        foreach ($agents as $agent) {
        	$no_days = Invoice::no_days($agent->id);
        	$amount = Invoice::amount($settings->amount,$settings->days,$no_days);
        	DB::table('agent_invoices')->where('id',$agent->id)->update(['no_days'=>$no_days,'amount'=>$amount]);
        }

        DB::table('agent_invoice_settings')->update(['updated_at'=>date("Y-m-d H:i:s")]);
        return redirect('/agentinv');
    }

    public function settings(Request $request)
    {

        DB::table('agent_invoice_settings')->update(['days'=>$request->days,'amount'=>$request->amount,'currency'=>$request->currency,'updated_at'=>date("Y-m-d H:i:s")]);
        return redirect('/agentinv/update');
    }

    public function getinfo($idval){

        $agent = DB::table('agent_invoices')->where('id',$idval)->first();

    echo json_encode(array("name"=>$agent->name,"start_date"=>$agent->start_date,"end_date"=>$agent->end_date,"status"=>$agent->status));

    }

}
 