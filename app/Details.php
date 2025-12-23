<?php
namespace App;

use Illuminate\Database\Eloquent\Model;
use DB;

class Details extends Model
{
   public static function getColumnWhere($table,$col,$val,$ret){
        $ret_val='';
        $data = DB::table($table)->where($col,$val)->first();
        if ($data) { $ret_val = $data->$ret; }
     
        return $ret_val;
   }

   public static function FindProjectId($ingroup="",$mobile="",$type=""){
     $ret_val= null;
     if ($type=='1') {
        $data = DB::table('group_lists')->select('id')->whereRaw('FIND_IN_SET(?, ingroups)', [$ingroup])->first();
        if (!empty($data)) { $ret_val = $data->id; }
     }else{
        $extension = substr($mobile, 0, 3);
        $data = DB::table('group_lists')->select('id')->where('extension', $extension)->first();
        if (!empty($data)) { $ret_val = $data->id; }
     }
     return $ret_val;
   }

   public static function FindProjectName($id=""){
        $ret_val='N/A';
        $data = DB::table('group_lists')->select('name')->where('id',$id)->first();
        if (!empty($data)) { $ret_val = $data->name; }
        return $ret_val;
   }

}

