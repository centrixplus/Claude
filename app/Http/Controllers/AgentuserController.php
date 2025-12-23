<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use App\VicidialUser;
use App\Average;
use Carbon\Carbon;

class AgentuserController extends Controller
{

    

    public function index(){

        $agents= VicidialUser::where('active','Y');
        $agents= $agents->get();
        return view('agent.user',compact('agents'));
    }

    public function store(Request $request)
    {

        $user_already = VicidialUser::where('user',$request->user)->first();
        if($user_already){
            $alert = 'User Already Exist';
            return redirect('/agent')->with('alert',$alert);
        }else{
           $user = VicidialUser::where('user_id',$request->source)->first();
            //print_r($request->source); exit();
            $new = $user->replicate();
            $new->user=$request->user;
            $new->pass=$request->pass;
            $new->full_name=$request->full_name;
            $new->user_id='';
            $new->save(); 
            $alert = 'New User Created';
            return redirect('/agent')->with('alert',$alert);
        }
        
        
    }

    public function update(Request $request){

        $agents= VicidialUser::where('user_id',$request->user_id)->update(['full_name'=>$request->full_name,'user'=>$request->user,'pass'=>$request->pass]);
         return redirect('/agent');
    }

    public function destroy($id)
    {
        VicidialUser::where('user_id',$id)->update(['active'=>'N']);
        
        return redirect('/agent');
    }


}
