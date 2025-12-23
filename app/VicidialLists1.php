<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VicidialLists1 extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_lists";
    public $timestamps = false;
    
 //    public static function FindName($id){
 //        $listnames = VicidialLists1::select('list_name')->where('list_id',$id)->first();
 //        $listname =  '';
 //        if($listnames){ $listname =  $listnames->list_name; }
	// 	return "$listname";
	// }
}







