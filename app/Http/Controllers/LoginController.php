<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
use App\User;
use DB;
use App\VicidialUser;
use App\VicidialUserGroup;
use App\VicidialCampaign;
use App\VicidialIngroup;
use App\Users;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        
        $users = Users::where('user_type','agent')->orderBy('id_user','desc')->paginate(100);
        return view('users.index',compact('users'));
    }

    public function customer()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaignids = Session::get('campaignid');
        
        $users = DB::table('account');
        if(!empty($campaignids)){
            $users = $users->whereIn('campaign_id',explode(",", $campaignids));
        }
        $users = $users->orderBy('id_account','desc')->paginate(100);
        return view('users.customer',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function campaign()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaigns = VicidialCampaign::select('campaign_id','campaign_name')->where('active','Y')->get();
        $ingroups = VicidialIngroup::select('group_id','group_name')->get();
        $user_campaigns = DB::table('user_campaigns')->orderBy('id','asc')->get();
        return view('users.campaign',compact('campaigns','ingroups','user_campaigns'));
    }

    public function create()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaigns = VicidialCampaign::select('campaign_id','campaign_name')->where('active','Y')->get();
        $usergroups = VicidialUserGroup::select('user_group','group_name')->get();
        return view('users.create',compact('campaigns','usergroups'));
    }

    public function usergroups($group="")
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $users = VicidialUser::select('user_id','user','user_group')->where('active','Y')->orderBy('user','asc')->get();
        $usergroups = VicidialUserGroup::select('user_group','group_name')->get();

        return view('users.usergroup',compact('users','usergroups','group'));
    }

    public function campaigngroup()
    {
    if(empty(Session::get('userid'))){ return redirect('/login'); }
        $campaigns = VicidialCampaign::select('campaign_id','campaign_name','user_group')->where('active','Y')->orderBy('campaign_name','asc')->get();
        $usergroups = VicidialUserGroup::select('user_group','group_name')->get();
        return view('users.campaigngroup',compact('campaigns','usergroups'));
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function campaignstore(Request $request)
    {
        $campaignid = '';
        $ingroups = '';
        if (count($request->groups) > 0) {
        $ingroups = implode(",", $request->groups);
        }

        $checkid =  DB::table('user_campaigns')->where('campaigns',$request->campaigns)->get();
        if(count($checkid) > 0){
            DB::table('user_campaigns')->where('campaigns',$request->campaigns)->update(['campaigns'=>$request->campaigns,'ingroups'=>$ingroups]);
        }      
        else{            
            DB::table('user_campaigns')->insert(['campaigns'=>$request->campaigns,'ingroups'=>$ingroups]);
        }     
        return redirect('/users/campaigns');

    }

    public function groupstore(Request $request)
    {
        $users = $request->users;
        if (!empty($users)) {
            VicidialUser::where('user_group',$request->groups)->update(['user_group'=>'None']);
        foreach ($users as $user) {
            $usersc = VicidialUser::select('user_id','user','user_group')->where('user_id',$user)->where('active','Y')->get();
            if(count($usersc) > 0){
            // print_r($user);
            // echo "<br>";
            VicidialUser::where('user_id',$user)->update(['user_group'=>$request->groups]);
            }  
        }
        }  
        // exit();
        return redirect('/users/groups');

    }

    public function usergroupstore(Request $request)
    {

        $campaigns = VicidialCampaign::select('campaign_id','active')->where('campaign_id',$request->campaigns)->where('active','Y')->get();

        if(count($campaigns) > 0){
            VicidialCampaign::where('campaign_id',$request->campaigns)->update(['user_group'=>$request->groups]);
        }    
        return redirect('/usergroups/campaigns');

    }


    public function userstore(Request $request)
    {
        $campaignid = '';
        $usergroups = '';
        if (count($request->campaigns) > 0) {
        $campaignid = implode(",", $request->campaigns);
        }
        if (count($request->groups) > 0) {
        $usergroups = implode(",", $request->groups);
        }
        Users::insert(['name'=>$request->name,'email'=>$request->email,'user_type'=>$request->user_type,'password'=>md5($request->password),'campaignid'=>$campaignid,'usergroups'=>$usergroups]);           
        return redirect('/users');

    }



    public function store(Request $request)
    {
        //print_r(md5($request->password)); exit(); 
        $user = Users::where('email',$request->email)->where('password',md5($request->password))->first();
        
        if($user){              
            Session::put('userid',$user->id_user);
            Session::put('username',$user->name);
            Session::put('useremail',$user->email);
            Session::put('usertype',$user->user_type);              
            Session::put('campaignid',$user->campaignid);              
            Session::put('usergroups',$user->usergroups);              
            return redirect('/');
        }
        else{
            return redirect('/login')->with('alert','invalid');
        }
    }


    public function logout()
    {       
            Session::put('userid','');
            Session::put('username','');
            Session::put('useremail','');
            Session::put('usertype','');         
            Session::put('campaignid','');      
            Session::put('usergroups','');    
            return redirect('/login');
        
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $user = User::where('id',$id)->first();
        $email = $user->email;
        $name = $user->name;
        return view('password',compact('id','name','email'))->with('alert','invalid');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Users::where('id_user',$id)->first();
        $campaigns = VicidialCampaign::select('campaign_id','campaign_name')->where('active','Y')->get();
        $usergroups = VicidialUserGroup::select('user_group','group_name')->get();
        return view('users.edit',compact('user','campaigns','usergroups'));
    }

    public function delete($id)
    {
        $user = Users::where('id_user',$id)->delete();
        return redirect('/users');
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
        //print_r(md5($request->password)); exit(); 
        $campaignid = '';
        $usergroups = '';
        if (count($request->campaigns) > 0) {
        $campaignid = implode(",", $request->campaigns);
        }
        if (count($request->groups) > 0) {
        $usergroups = implode(",", $request->groups);
        }

    	if(!empty($request->password)){
    		$password = md5($request->password);
    	}
    	else{   		
    		$password = $request->cpassword;
    	}
        //print_r($campaignid); exit(); 
        Users::where('id_user',$id)->update(['name'=>$request->name,'email'=>$request->email,'password'=>$password,'campaignid'=>$campaignid,'usergroups'=>$usergroups]);           
        return redirect('/users');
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
