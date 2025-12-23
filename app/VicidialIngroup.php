<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VicidialIngroup extends Model
{
	protected $connection = 'mysql2';
    protected  $table="vicidial_inbound_groups";
    public $timestamps = false;
    
    public static function Options($id){
        $lists = VicidialIngroup::select('group_id','group_name')->where('active','Y')->get();
        $divhtml =  '<option value="All">Select All</option>';
        
        if ($lists) {
        foreach($lists as $list){
        	if ($list->group_id == $id) { $selected =  ' selected'; }else{ $selected =  ''; }
        	$divhtml .= '<option value="'.$list->group_id.'"'.$selected.'>'.$list->group_name.'</option>';
        }
        }
    return $divhtml;
    }
}
