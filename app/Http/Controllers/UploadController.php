<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Requests;
use DB;
use Session;
use Excel;
use App\VicidialList;
use App\VicidialList1;
use App\Enquiry;
use Auth;

class UploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); 
    }
    
    public function index()
    {
        return view('lists.upload');
    }

    public function store(Request $request)
    {
        header('Content-Type: text/html; charset=utf-8');

        $path = $request->file('import_file')->getRealPath();

        $data = Excel::load($path)->get();
        
        $headerRow = $data->first()->keys()->toArray();
        $listid = $request->listid;
        //print_r($headerRow); exit();
        $rec_count=0;
        $isphone=0;
        $isalready=0;
        $isblocked=0;
        $vinno=0;
        if(count($data) > 0){
        foreach ($data as $key => $value) {
            $addstatus=0;
            if(!empty($value->vin)){ 
            $vinno = $value->vin;
            $phone = $this->vinphone($value->vin);
            $blockcount = Enquiry::blocknumber($phone,$value->vin,$listid);
            //$blockcount = '0';
            $alrdycount = VicidialList::where('status','NEW')->where('list_id',$listid)->where('phone_number',$phone)->count();
            //print_r($phone);
            if (!empty($phone) && is_numeric($phone) && $alrdycount == '0' && $blockcount == '0') {
            //print_r($phone);
            $leadid = VicidialList1::insertGetId(['first_name' => 'CEC Vin', 'phone_number' => $phone,'vendor_lead_code' => $value->vin,'source_id' => $value->magic_number,'list_id' => $listid,'batchno' => $request->batchno,'entry_date' => date("Y-m-d H:i:s"),'status'=>'NEW','called_since_last_reset'=>'N']);

            $addstatus=1;
            $rec_count++;
            }
            else{
            if (empty($phone)) { $isphone++; }
            if ($alrdycount > 0) { $isalready++; }
            if ($isblocked > 0) { $isblocked++; }
            }

            }
            if ($addstatus == '0') {
                DB::table('cec_leads')->insert(['vin'=>$vinno,'listid' => $listid,'date_add' => date("Y-m-d H:i:s")]);
            }
        }

            $lilog = $rec_count." records added";
            DB::table('lists_log')->insert(['log' => $lilog,'listid' => $listid,'userid' => Auth::user()->id]);
            $alert = '<strong> '.$rec_count.'</strong> Records Added Successfully';
            $alert .= '<br><strong class="text-danger"> '.$isphone.'</strong> Phone Number Not Found';
            $alert .= '<br><strong class="text-danger"> '.$alrdycount.'</strong> Already In Dialable';
            $alert .= '<br><strong class="text-danger"> '.$isblocked.'</strong> Is Blocked';
        }
        //exit();
        return redirect('/autoupload')->with('alert', $alert);

    }

    public function vinphone($vinno)
    {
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





