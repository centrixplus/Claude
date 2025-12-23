<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests;
use Session;
use App\User;
use DB;
use Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index()
    {   
        $user = DB::table('users')->where('id',Auth::user()->id)->first();
        return view('profile',compact('user'));
    }
   
    public function update(Request $request)
    {
    
    	if(!empty($request->password)){
    		$password=Hash::make($request->password);
    	}
    	else{   		
    		$password = $request->password1;
    	}
        //print_r($campaignid); exit(); 
        DB::table('users')->where('id',$request->userid)->update(['password'=>$password]);           
        return redirect('/logout');
    }

    public function user()
    {   
        $users = DB::table('users')->where('campaign','CEC')->get();
        return view('user',compact('users'));
    }

    public function store(Request $request)
    {
        $password=Hash::make($request->password);
        DB::table('users')->insert(['name' => $request->name,'email' => $request->email,'password' => $password,'campaign' =>'CEC']);    
        return redirect('/user');
    }

    
}







