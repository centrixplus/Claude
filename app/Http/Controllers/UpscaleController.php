<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session;
use App\VicidialCampaign;

class UpscaleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }

        $vehicle_upscales = DB::table('vehicle_upscales')->where('delete_status','0');
        $campaignids = Session::get('campaignid');

        if(!empty($campaignids)){
            $vehicle_upscales = $vehicle_upscales->whereIn('campaign_id',explode(",", $campaignids));
        }
        $vehicle_upscales = $vehicle_upscales->get();
        return view('upscale.index',compact('vehicle_upscales'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaignids = Session::get('campaignid');

        $brands = DB::table('brands')->where('delete_status','0')->orderBy('id','asc')->get();
        $brand_models = DB::table('brand_models')->where('delete_status','0')->orderBy('id','asc')->get();
        return view('upscale.create',compact('brands','brand_models'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //print_r($request->all()); exit();
        DB::table('vehicle_upscales')->insert(['topic'=>$request->topic,'brand'=>$request->interest,'model'=>$request->brandmodel,'campaign_id'=>'','description'=>$request->description]);

        return redirect('/upscale');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaignids = Session::get('campaignid');

        $brands = DB::table('brands')->where('delete_status','0')->orderBy('id','asc')->get();
        $brand_models = DB::table('brand_models')->where('delete_status','0')->orderBy('id','asc')->get();

        $upscale = DB::table('vehicle_upscales')->where('id',$id)->get();
        return view('upscale.edit',compact('upscale','brands','brand_models'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //print_r($request->all()); exit();
        if(!empty($request->campaigns)){
            $campaigns = implode(",", $request->campaigns);
        }
        DB::table('vehicle_upscales')->where('id',$id)->update(['topic'=>$request->topic,'brand'=>$request->interest,'model'=>$request->brandmodel,'campaign_id'=>'','description'=>$request->description]);

        return redirect('/upscale');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table('vehicle_upscales')->where('id',$id)->update(['delete_status'=>'1']);
        return redirect('/upscale');
    }

    public function getmodel(Request $request)
    {
    if($request->ajax())
    {
            $brand = 0;
            $divhtml = '';  

        if(isset($_POST['brand']) && !empty($_POST['brand'])) {

            $brand = $_POST['brand'];

            $brands = DB::table('brands')->where('name',$brand)->first();
            $models = DB::table('brand_models')->where('brand_id',$brands->id)->where('delete_status','0')->orderBy('id','asc')->get();

            if(count($models) > 0){

            $divhtml.='<option value="">Select</option>'; 
            foreach ($models as $model) {
                $divhtml.='<option value="'.$model->name.'">'.$model->name.'</option>'; 
            }


            }

        }
        echo json_encode(array("divhtml"=>$divhtml));
    }

    }


    public function getbrand(Request $request)
    {
    if($request->ajax())
    {
            $brand = 0;
            $divhtml = '';  

        if(isset($_POST['brand']) && !empty($_POST['brand'])) {

            $brand = $_POST['brand'];

            $models = DB::table('brand_models')->where('name',$brand)->first();

            $brands = DB::table('brands')->where('id',$models->brand_id)->first();

                $divhtml = $brands->name; 


        }
        echo json_encode(array("divhtml"=>$divhtml));
    }

    }
}
