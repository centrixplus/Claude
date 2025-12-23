<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VicidialUser extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_users";
    public $timestamps = false;

    public static function FindName($name){
        $listnames = VicidialUser::select('full_name')->where('user',$name)->first();
        $listname =  '';
        if($listnames){ $listname =  $listnames->full_name; }
        return "$listname";
    }
}
