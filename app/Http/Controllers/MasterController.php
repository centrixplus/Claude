<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\MKtargt;
use App\MKtarud;
use App\MKhisty;
use App\MKvlink;
use App\MKvehic;
use App\MKnewst;
use App\MKnatcd;
use Session;
use Excel;

class MasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    public function events(Request $request)
    {
        $events = DB::table('events')->where('delete_status','0')->get();
        return view('master.index',compact('events'));
    }


    public function eventstore(Request $request)
    {
        DB::table('events')->insert(['name' => $request->name,'description' => $request->description]);
        return redirect('/master/events');
    }

    public function brands(Request $request)
    {
        $brands = DB::table('brands')->where('delete_status','0')->get();
        return view('master.brand',compact('brands'));
    }


    public function brandstore(Request $request)
    {
        DB::table('brands')->insert(['name' => $request->name,'description' => $request->description]);
        return redirect('/master/brands');
    }

    public function models(Request $request)
    {
        $models = DB::table('brand_models')->where('delete_status','0')->get();
        $brands = DB::table('brands')->where('delete_status','0')->get();
        return view('master.model',compact('models','brands'));
    }


    public function modelstore(Request $request)
    {
        DB::table('brand_models')->insert(['brand_id' => $request->brand_id,'name' => $request->name]);
        return redirect('/master/models');
    }

    public function campaigns(Request $request)
    {
        $campaigns = DB::table('campaigns')->where('delete_status','0')->get();
        return view('master.campaigns',compact('campaigns'));
    }


    public function campaignstore(Request $request)
    {
        DB::table('campaigns')->insert(['name' => $request->name,'description' => $request->description]);
        return redirect('/master/campaigns');
    }

    public function showroom(Request $request)
    {
        $showrooms = DB::table('showrooms')->where('delete_status','0')->get();
        return view('master.showroom',compact('showrooms'));
    }


    public function showroomstore(Request $request)
    {
        if ($request->idval == '0') {
        DB::table('showrooms')->insert(['mainid' => $request->mainid,'name' => $request->name,'description' => $request->description]);
        }
        else{
        DB::table('showrooms')->where('id',$request->idval)->update(['mainid' => $request->mainid,'name' => $request->name,'description' => $request->description]);         
        }
        return redirect('/master/showroom');
    }

    public function salesman(Request $request)
    {
        $showrooms = DB::table('showrooms')->where('delete_status','0')->get();
        $salesmans = DB::table('salesmans')->where('delete_status','0')->get();
        return view('master.salesman',compact('salesmans','showrooms'));
    }


    public function salesmanstore(Request $request)
    {
        DB::table('salesmans')->insert(['showroom_id' => $request->showroom_id,'name' => $request->name,'description' => $request->description]);
        return redirect('/master/salesman');
    }

    public function center(Request $request)
    {
        $showrooms = DB::table('service_centers')->where('delete_status','0')->get();
        return view('master.center',compact('showrooms'));
    }


    public function centerstore(Request $request)
    {
        if ($request->idval == '0') {
        DB::table('service_centers')->insert(['mainid' => $request->mainid,'name' => $request->name,'description' => $request->description]);
        }
        else{
        DB::table('service_centers')->where('id',$request->idval)->update(['mainid' => $request->mainid,'name' => $request->name,'description' => $request->description]);         
        }
        return redirect('/master/center');
    }

    public function advisor(Request $request)
    {
        $showrooms = DB::table('service_centers')->where('delete_status','0')->get();
        $salesmans = DB::table('sale_advisors')->where('delete_status','0')->get();
        return view('master.advisor',compact('salesmans','showrooms'));
    }


    public function advisorstore(Request $request)
    {
        DB::table('sale_advisors')->insert(['center_id' => $request->center_id,'name' => $request->name,'description' => $request->description]);
        return redirect('/master/advisor');
    }

    
    public function tables(Request $request)
    {
        $account = MKtargt::where('phone004','!=','')->orderBy('magic','desc')->skip(0)->take(5)->get();    
        return view('tables.index',compact('account'));
    }
    public function tablestore(Request $request)
    {
        if(!empty($request->exptype == '1')){
        if(!empty($request->phone)){
            $phone = $request->phone;
            $account = MKtargt::where('phone004',$phone)->get();
        }
        else if(!empty($request->cusid)){
            $cusid = $request->cusid;
            $account = MKtargt::where('magic',$cusid)->get();
        }
        else{
        $account = MKtargt::where('phone004','!=','')->orderBy('magic','desc')->skip(0)->take(5)->get();            
        }

        if($account){
            $type = 'xlsx';

            $data = array();
            $data = $account; 
                Excel::create('Customer Details', function($excel) use($data) {

                $excel->sheet('Sheetname', function($sheet) use($data) {

                $sheet->fromArray($data);

                  });

                })->export('xlsx');

        }
        }

        if(!empty($request->exptype == '2')){
        if(!empty($request->phone)){
            $phone = $request->phone;

            $account = MKvehic::join('mk_20_vlink','mk_20_vehic.magic', '=','mk_20_vlink.vehmagic')->join('mk_20_targt','mk_20_vlink.ctmagic', '=','mk_20_targt.magic')->select('mk_20_vlink.ctmagic','mk_20_vehic.*')->where('mk_20_targt.phone004',$phone)->get();
        }
        else if(!empty($request->cusid)){
            $cusid = $request->cusid;
            $account = MKvehic::where('magic',$cusid)->get();
        }
        else{
        $campaignids = '1GNSC7EC1HR511792,1G1Y92D72F5110192,1GNSC6ECXFR579628,1GNER8KW5KJ236742,2G1F91E30C9111420,LZWADAGA3MB005181';
        $account = MKvehic::whereIn('chassis',explode(",", $campaignids))->get();            
        }

        if($account){
            $type = 'xlsx';

            $data = array();
            $data = $account; 
                Excel::create('Vehicle Details', function($excel) use($data) {

                $excel->sheet('Sheetname', function($sheet) use($data) {

                $sheet->fromArray($data);

                  });

                })->export('xlsx');

        }
        }

        if(!empty($request->exptype == '3')){
        if(!empty($request->phone)){
            $phone = $request->phone;

            $account = MKnatcd::where('natcode',$phone)->get();
        }
        else{
            $account = MKnatcd::get();          
        }

        if($account){
            $type = 'xlsx';

            $data = array();
            $data = $account; 
                Excel::create('Nationality Details', function($excel) use($data) {

                $excel->sheet('Sheetname', function($sheet) use($data) {

                $sheet->fromArray($data);

                  });

                })->export('xlsx');

        }
        }



        if(!empty($request->exptype == '4')){
        if(!empty($request->phone)){
            $phone = $request->phone;

            $account = MKtarud::join('mk_20_targt','mk_20_tarud.magic', '=','mk_20_targt.magic')->select('mk_20_tarud.*')->where('mk_20_targt.phone004',$phone)->get();
        }
        else if(!empty($request->cusid)){
            $cusid = $request->cusid;
            $account = MKtarud::where('magic',$cusid)->get();
        }
        else{
        $account = MKtarud::where('magic','!=','')->orderBy('magic','desc')->skip(0)->take(5)->get();            
        }

        if($account){
            $type = 'xlsx';

            $data = array();
            $data = $account; 
                Excel::create('Vehicle Details', function($excel) use($data) {

                $excel->sheet('Sheetname', function($sheet) use($data) {

                $sheet->fromArray($data);

                  });

                })->export('xlsx');

        }
        }

        return redirect('/master/tables');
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroyevent($id)
    {
        DB::table('events')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/event');
    }

    public function destroymodel($id)
    {
        DB::table('brand_models')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/models');
    }

    

    public function destroybrand($id)
    {
        DB::table('brands')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/brands');
    }

    

    public function destroycampaigns($id)
    {
        DB::table('campaigns')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/campaigns');
    }

    public function destroyshowroom($id)
    {
        DB::table('showrooms')->where('id',$id)->update(['delete_status'=>'1','mainid'=>'']);
        

        return redirect('/master/showroom');
    }

    public function destroycenter($id)
    {
        DB::table('service_centers')->where('id',$id)->update(['delete_status'=>'1','mainid'=>'']);
        

        return redirect('/master/center');
    }

    public function destroyadvisor($id)
    {
        DB::table('sale_advisors')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/advisor');
    }

    public function destroysalesman($id)
    {
        DB::table('salesmans')->where('id',$id)->update(['delete_status'=>'1']);
        

        return redirect('/master/salesman');
    }

    

    

    
}
