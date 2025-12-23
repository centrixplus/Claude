<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\VicidialList1;
use App\Enquiry;
use Redirect;

class CustomerController extends Controller
{
    /** 
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response 
     */
    public function index($mobile=0,$ingroup="",$listid="",$leadid="",$agent="")
    {
        $listdetails = VicidialList1::select('vendor_lead_code')->where('lead_id',$leadid)->first();
        $ctype = '2';
        $leadout = \App\VicidialCloserLog::where('lead_id',$leadid)->count();
        if($leadout>0){ $ctype = '1'; }
        //if(!empty($_GET['ctype'])){ $ctype = $_GET['ctype']; }
        $enquiry_categories = DB::table('enquiry_categories')->select('id_enquiry_category','category_name')->where('category_type',$ctype)->orderBy('category_name','asc')->get();
        $project_id = \App\Details::FindProjectId($ingroup,$mobile,$ctype);
        $project_name = \App\Details::FindProjectName($project_id);
        return view('customer.index',compact('listdetails','enquiry_categories','mobile','leadid','ingroup','listid','agent','project_id','project_name','ctype'));
    }

    public function customersearch($mobile=0,$ingroup="",$listid="",$leadid="",$agent="")
    {
        $regno = str_replace("__","/",$regno);
        echo $regno;
    }

    public function store(Request $request)
    {
        $opp_id = DB::table('enquiries')->insertGetId(['leadid'=>$request->leadid,'ingroup'=>$request->ingroup,'listid'=>$request->listid,'mobile'=>$request->mobile,'agent'=>$request->agent,'type'=>$request->type,'category_id'=>$request->category_id,'customer'=>$request->customer,'email'=>$request->email,'description'=>$request->description,'address'=>$request->address,'project_id'=>$request->project_id,'department'=>$request->department,'created_at'=>date("Y-m-d H:i:s")]);  
        return Redirect::back()->with('msg','Inquiry details updated');
    }

    public function getenquiries($mobile){

    $divhtml = "";
    $enquiries = DB::table('enquiries')->where('mobile',$mobile)->orderBy('id','desc')->limit(10)->get();
   
    foreach ($enquiries as $app) {
        $divhtml .= "<tr>
                    <td>".$app->id."</td>
                    <td>".date('d/m/Y H:i:s',strtotime($app->created_at))."</td>
                    <td>".$app->leadid."</td>
                    <td>".$app->ingroup."</td>
                    <td>".$app->agent."</td>
                    <td>".$app->customer."</td>
                    <td>".$app->type."</td>
                    <td>".Enquiry::FindName($app->category_id)."</td>
                    <td>".$app->description."</td>
                    </tr>";
    }
    echo json_encode(array("enqhtml"=>$divhtml));

    }


}








