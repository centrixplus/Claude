<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use App\VicidialCampaign;

class OptionsController extends Controller
{
    public function campaigns($id){
        $lists = VicidialCampaign::select('campaign_id','campaign_name')->where('active','Y')->get();
        $divhtml =  '<option value="All">All</option>';
        $selected =  '';
        if ($lists) {
        foreach($lists as $list){
        	if ($list->campaign_id == $id) { $selected =  ' selected'; }
        	$divhtml .= '<option value="'.$list->campaign_id.'"'.$selected.'>'.$list->campaign_name.'</option>';
        }
        }
    echo json_encode(array("listhtml"=>$divhtml));
    }

}
