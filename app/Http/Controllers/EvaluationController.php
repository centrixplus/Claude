<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Session; 
use Illuminate\Support\Facades\Input; //header
use Excel;
use App\VicidialList;

class EvaluationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function index($fromdate='',$todate='')
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }

        if (empty($fromdate) && empty($todate)){
            $fromdate = date("Y-m-d");
            $todate = date("Y-m-d");
        }
        $todate1 = date('Y-m-d', strtotime("+1 day", strtotime($todate)));
        $evaluations = DB::table('evaluation1')->whereBetween('date_added',[$fromdate, $todate1])->get();

        return view('evaluation.index',compact('fromdate','todate','evaluations'));
    }

    public function insales($id=0)
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }

        $fromdate = date("Y-m-d");
        $agent = "";
        $mobile = "";

        $file_type = VicidialList::where('lead_id',$id)->first();
        if($file_type){
            $agent = $file_type->user;
            $mobile = $file_type->phone_number;
        }

        return view('evaluation.insales',compact('id','mobile','agent'));
    }

    public function inservice($id=0)
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
    
        $fromdate = date("Y-m-d");
        $agent = "";
        $mobile = "";

        $file_type = VicidialList::where('lead_id',$id)->first();
        if($file_type){
            $agent = $file_type->user;
            $mobile = $file_type->phone_number;
        }

        return view('evaluation.inservice',compact('id','mobile','agent'));
    }

    public function outsales($id=0)
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
    
        $fromdate = date("Y-m-d");
        $agent = "";
        $mobile = "";

        $file_type = VicidialList::where('lead_id',$id)->first();
        if($file_type){
            $agent = $file_type->user;
            $mobile = $file_type->phone_number;
        }

        return view('evaluation.outsales',compact('id','mobile','agent'));
    }

    public function outservice($id=0)
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
    
        $fromdate = date("Y-m-d");
        $agent = "";
        $mobile = "";

        $file_type = VicidialList::where('lead_id',$id)->first();
        if($file_type){
            $agent = $file_type->user;
            $mobile = $file_type->phone_number;
        }

        return view('evaluation.outservice',compact('id','mobile','agent'));
    }

    public function store(Request $request)
    {
        //print_r($request->all()); exit();

        $evaluation1 = DB::table('evaluation1')->where('parent_id',$request->leadid)->where('typeid',$request->typeid)->first();
        if ($evaluation1) { 
            DB::table('evaluation1')->where('parent_id',$request->leadid)->update(['evaluator' => $request->evaluator,'agent' => $request->agent,'mobile' => $request->mobile,'typeid' => $request->typeid,'field1' => $request->field1,'fieldperval1' => $request->fieldperval1,'field2' => $request->field2,'fieldperval2' => $request->fieldperval2,'field3' => $request->field3,'fieldperval3' => $request->fieldperval3,'field4' => $request->field4,'fieldperval4' => $request->fieldperval4,'field5' => $request->field5,'fieldperval5' => $request->fieldperval5,'field6' => $request->field6,'fieldperval6' => $request->fieldperval6,'field7' => $request->field7,'fieldperval7' => $request->fieldperval7]);

        DB::table('evaluation2')->where('parent_id',$request->leadid)->update(['mobile' => $request->mobile,'typeid' => $request->typeid,'sec1o' => $request->sec1o,'sec1p' => $request->sec1p,'sec2o' => $request->sec2o,'sec2p' => $request->sec2p,'sec3o' => $request->sec3o,'sec3p' => $request->sec3p,'sec4o' => $request->sec4o,'sec4p' => $request->sec4p,'sec5o' => $request->sec5o,'sec5p' => $request->sec5p,'sec6o' => $request->sec6o,'sec6p' => $request->sec6p,'sec7o' => $request->sec7o,'sec7p' => $request->sec7p,'sec8o' => $request->sec8o,'sec8p' => $request->sec8p,'sec9o' => $request->sec9o,'sec9p' => $request->sec9p,'sec10o' => $request->sec10o,'sec10p' => $request->sec10p,'sec11o' => $request->sec11o,'sec11p' => $request->sec11p,'sec12o' => $request->sec12o,'sec12p' => $request->sec12p,'sec13o' => $request->sec13o,'sec13p' => $request->sec13p,'sec14o' => $request->sec14o,'sec14p' => $request->sec14p,'sec15o' => $request->sec15o,'sec15p' => $request->sec15p,'sec16o' => $request->sec16o,'sec16p' => $request->sec16p,'sec17o' => $request->sec17o,'sec17p' => $request->sec17p,'sec18o' => $request->sec18o,'sec18p' => $request->sec18p,'sec19o' => $request->sec19o,'sec19p' => $request->sec19p,'sec20o' => $request->sec20o,'sec20p' => $request->sec20p,'sec21o' => $request->sec21o,'sec21p' => $request->sec21p,'sec22o' => $request->sec22o,'sec22p' => $request->sec22p,'sec23o' => $request->sec23o,'sec23p' => $request->sec23p,'sec24o' => $request->sec24o,'sec24p' => $request->sec24p,'sec25o' => $request->sec25o,'sec25p' => $request->sec25p,'sec26o' => $request->sec26o,'sec26p' => $request->sec26p,'sec27o' => $request->sec27o,'sec27p' => $request->sec27p,'sec28o' => $request->sec28o,'sec28p' => $request->sec28p,'sec29o' => $request->sec29o,'sec29p' => $request->sec29p,'sec30o' => $request->sec30o,'sec30p' => $request->sec30p,'sec31o' => $request->sec31o,'sec31p' => $request->sec31p]);
        }
        else{
            DB::table('evaluation1')->insert(['parent_id' => $request->leadid,'evaluator' => $request->evaluator,'agent' => $request->agent,'mobile' => $request->mobile,'typeid' => $request->typeid,'field1' => $request->field1,'fieldperval1' => $request->fieldperval1,'field2' => $request->field2,'fieldperval2' => $request->fieldperval2,'field3' => $request->field3,'fieldperval3' => $request->fieldperval3,'field4' => $request->field4,'fieldperval4' => $request->fieldperval4,'field5' => $request->field5,'fieldperval5' => $request->fieldperval5,'field6' => $request->field6,'fieldperval6' => $request->fieldperval6,'field7' => $request->field7,'fieldperval7' => $request->fieldperval7]);

        DB::table('evaluation2')->insert(['parent_id' => $request->leadid,'mobile' => $request->mobile,'typeid' => $request->typeid,'sec1o' => $request->sec1o,'sec1p' => $request->sec1p,'sec2o' => $request->sec2o,'sec2p' => $request->sec2p,'sec3o' => $request->sec3o,'sec3p' => $request->sec3p,'sec4o' => $request->sec4o,'sec4p' => $request->sec4p,'sec5o' => $request->sec5o,'sec5p' => $request->sec5p,'sec6o' => $request->sec6o,'sec6p' => $request->sec6p,'sec7o' => $request->sec7o,'sec7p' => $request->sec7p,'sec8o' => $request->sec8o,'sec8p' => $request->sec8p,'sec9o' => $request->sec9o,'sec9p' => $request->sec9p,'sec10o' => $request->sec10o,'sec10p' => $request->sec10p,'sec11o' => $request->sec11o,'sec11p' => $request->sec11p,'sec12o' => $request->sec12o,'sec12p' => $request->sec12p,'sec13o' => $request->sec13o,'sec13p' => $request->sec13p,'sec14o' => $request->sec14o,'sec14p' => $request->sec14p,'sec15o' => $request->sec15o,'sec15p' => $request->sec15p,'sec16o' => $request->sec16o,'sec16p' => $request->sec16p,'sec17o' => $request->sec17o,'sec17p' => $request->sec17p,'sec18o' => $request->sec18o,'sec18p' => $request->sec18p,'sec19o' => $request->sec19o,'sec19p' => $request->sec19p,'sec20o' => $request->sec20o,'sec20p' => $request->sec20p,'sec21o' => $request->sec21o,'sec21p' => $request->sec21p,'sec22o' => $request->sec22o,'sec22p' => $request->sec22p,'sec23o' => $request->sec23o,'sec23p' => $request->sec23p,'sec24o' => $request->sec24o,'sec24p' => $request->sec24p,'sec25o' => $request->sec25o,'sec25p' => $request->sec25p,'sec26o' => $request->sec26o,'sec26p' => $request->sec26p,'sec27o' => $request->sec27o,'sec27p' => $request->sec27p,'sec28o' => $request->sec28o,'sec28p' => $request->sec28p,'sec29o' => $request->sec29o,'sec29p' => $request->sec29p,'sec30o' => $request->sec30o,'sec30p' => $request->sec30p,'sec31o' => $request->sec31o,'sec31p' => $request->sec31p]);

        }

        return redirect('/evaluation');    
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //print_r($id); exit();
        $evaluations = DB::table('evaluation1')->where('id',$id)->first();

        if ($evaluations->typeid == '1') {
            return redirect('/evaluation/insales/'.$evaluations->parent_id);
        }
        else if ($evaluations->typeid == '2') {
            return redirect('/evaluation/inservice/'.$evaluations->parent_id);
        }
        else if ($evaluations->typeid == '3') {
            return redirect('/evaluation/outsales/'.$evaluations->parent_id);
        }
        else if ($evaluations->typeid == '4') {
            return redirect('/evaluation/outservice/'.$evaluations->parent_id);
        }

        else {
            return redirect('/evaluation');
        }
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
    public function destroy($id)
    {
        //
    }
}
