<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Auth;
use DB;

class Enquiry extends Model
{
    protected  $table="enquiries";
    public $timestamps = false;

    public static function Details($id){
    $divhtml = "";
    $app = Enquiry::select('id_opp','id_process_lead','enquiry_category','enquiry_subcategory','enquiry_subcategory2','wipno','description')->where('id_opp',$id)->first();
   
    if ($app) {
        $divhtml = "
                    <td>".$app->id_opp."</td>
                    <td>".$app->id_process_lead."</td>
                    <td>".$app->wipno."</td>
                    <td>".Enquiry::FindName($app->enquiry_category)."</td>
                    <td>".Enquiry::FindName($app->enquiry_subcategory)."</td>
                    <td>".Enquiry::FindName($app->enquiry_subcategory2)."</td>
                    <td>".$app->description."</td>
                    ";
    }

    return "$divhtml";
    }

    public static function FindName($id){
        $name = '';
        $enqname = DB::table('enquiry_categories')->select('category_name')->where('id_enquiry_category',$id)->first();
        if ($enqname) {
        	$name = $enqname->category_name;
        }
		return "$name";
	}

    public static function blocknumber($phone,$chassis,$listid){
        $blockcount = DB::table('blocked_lists')->where('listid',$listid)->where('mobile',$phone)->where('delete_status','0')->count();
        return $blockcount;
    }

    public static function FindVin($id){
        $chassis = '';
        $mk_vehic = DB::table('mk_vehic')->select('chassis')->where('magic',$id)->first();
        if ($mk_vehic) {
            $chassis = $mk_vehic->chassis;
        }
        return "$chassis";
    }

    public static function vinphone($vinno){
            $curl = curl_init();
            curl_setopt_array($curl, array(
              CURLOPT_URL => 'http://172.16.4.163/GmAuto/alghanim/index.php/getvinphone1?vinno='.$vinno.'',
              CURLOPT_RETURNTRANSFER => true,
              CURLOPT_ENCODING => '',
              CURLOPT_MAXREDIRS => 10,
              CURLOPT_TIMEOUT => 0,
              CURLOPT_FOLLOWLOCATION => true,
              CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
              CURLOPT_CUSTOMREQUEST => 'GET',
              CURLOPT_HTTPHEADER => array(
                'Cookie: XSRF-TOKEN=eyJpdiI6IkpPdXh3MFJWMjAyXC80YmZCQ1VROGNRPT0iLCJ2YWx1ZSI6Im9lVmJsdSswY3cxcjV3MFdMRTMyM3NFbTN1VnhjMkVKS3VnMGFJczNrUDFkS2czWTczZFZlR1prVWZJZ2s0em9IZERzZzVKTlwvb25zM2ZXb1ZjdjBEdz09IiwibWFjIjoiZDQzNWNmMDhjYmE3NmU2MjRiZDhhZDM4N2Q1MTMwZGE3MThlOWI4NGVmMzgzNmVlYzQyNDhjYjMxM2NkZjYwOSJ9; laravel_session=eyJpdiI6InhQM1RKXC83RlwvbVwvTG8zYndLTDl4Wnc9PSIsInZhbHVlIjoidFpMQmJlN1RcL1pqV1hEZEVaXC96QUtia1NkMDNmWSt4QmFrXC8zWDBJbE9BNUM4cUk3RjVpVlNGWlBnTFB3NFVZTWh0VHVZUkVKOEZJQkFHMHRMd1I5clE9PSIsIm1hYyI6ImE2NDRlN2I4ZTYyMjY0MDJkNzYxMjczNzI0NzljZmM1NWRiNTk1MTVlYWI0YWU4YTUwZmU1MmJhOGE3NGZhZjQifQ%3D%3D'
              ), 
            ));

            $response = curl_exec($curl);

            curl_close($curl);
            return $response;
    }


}





