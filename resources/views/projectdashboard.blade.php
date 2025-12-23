@extends('layouts.master')
@section('title', 'Dashboard')
@section('pageBody')
<div class="row">
<div class="card">
<div class="card-body p-1 text-center">
<div class="table-responsive d-none">
    <table class="table align-middle table-striped">
        <thead class="table-secondary">
            <tr>
                <th> Project Name</th>
                <th> Station</th>
                <th> UserID</th>
                <th> SessionID</th>
                <th> Status</th>
                <th class="c-rowss"> Campaign</th>
            </tr>
        </thead>
        <tbody>
        @foreach($list_idss as $lids1)
            <tr>
                <td><b>{{$lids1->name}}</b></td>
                <td colspan="4" class="vdiv-{{$lids1->key}}"></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-secondary">
            <tr>
                <th> UserID</th>
                <!-- <th> Station</th>
                <th> SessionID</th> -->
                <th> Status</th>
                <th> Projects</th>
                <th> Campaign</th>
            </tr>
        </thead>
        <tbody class="liveprojects">
            @if(count($liveagents)>0)
            @foreach ($liveagents as $live)
            <?php

                  $pause_code = '';
                  if($live->status == 'PAUSED') {
                  $pausecode = App\VicidialAgentLog::select('user','sub_status','agent_log_id')->where('user',$live->user)->orderBy('agent_log_id','desc')->first();
                  if ($pausecode) {
                    if($pausecode->sub_status == 'Smokin'){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">Smoking</span>';
                    }
                    else if($pausecode->sub_status == 'Specia'){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">Special Task</span>';
                    }
                    else if($pausecode->sub_status == 'Washro'){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">Washroom</span>';
                    }
                    else if($pausecode->sub_status == 'Traini'){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">Training</span>';
                    }
                    else if($pausecode->sub_status == 'Meatin'){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">Meating</span>';
                    }
                    else if(!empty($pausecode->sub_status)){
                      $pause_code = '<span class="badge ms-2 font-size-11 bg-info">'.$pausecode->sub_status.'</span>';
                    }
                  }
                  }
            ?>
            <tr>
                <td>{{ucfirst($live->user)}}</td>
                <!-- <td>{{$live->extension}}</td>
                <td>{{$live->conf_exten}}</td> -->
                <td><span class="badge font-size-12 @if($live->status=='CLOSER'||$live->status=='INCALL')bg-success @elseif($live->status=='PAUSED')bg-warning @elseif($live->status=='CLOSER')@else bg-info @endif">@if($live->status=='CLOSER')Ready @else{{$live->status}}@endif</span>{!!$pause_code!!}</td>
                <td class="pdiv-{{$live->user}}">@foreach($list_idss as $prj)@if(str_contains($live->closer_campaigns, $prj->key)==true)<span class="badge ms-2 font-size-11 bg-secondary">{{$prj->name}}</span>@endif @endforeach</td>
                <td>{{$live->campaign_id}}</td>
            </tr>
            @endforeach 
            @else
            <tr class="text-center"><td colspan="5">No live agents<td></tr>
            @endif
        </tbody>
    </table>
</div>

</div>
</div>
</div>
<div class="row">
<div class="col-xl-12">
    <div class="card">
        <div class="card-body text-center">
            <h4 class="card-title mb-4">Agent SLA</h4>
            <div id="radial_agent" class="apex-charts" dir="ltr"></div>
        </div>
    </div>
</div>
@foreach($list_idss as $lids1)
<div class="col-xl-4">
    <div class="card">
        <div class="card-body text-center">
            <h4 class="card-title mb-4">{{$lids1->name}}</h4>
            <div id="pie_chart{{$lids1->id}}" class="apex-charts" dir="ltr"></div>
        </div>
    </div>
</div>
@endforeach
</div>
@stop
@section('ScriptPage')
<script src="{{asset('/assets')}}/apexcharts/dist/apexcharts.js"></script>
<script type="text/javascript">
getliveprojects();
$( document ).ready(function() {
setInterval(function(){ 
	//getliveprojects();
    window.location.reload(true);
}, 10000);
});
function getliveprojects() {
var exportloutboundurl = "{{url('/getliveproject')}}/0";
$.getJSON(exportloutboundurl, function(data) {
    $(".liveprojects").html(data.html);
});
}
function getliveagents() {
<?php foreach($list_idss as $lids1) { ?>
var exportloutboundurl = "{{url('/getliveproject')}}/"+"{{$lids1->key}}";
$.getJSON(exportloutboundurl, function(data) {
    $(".vdiv-"+data.key).html(data.html);
});
<?php } ?>
}

<?php foreach($list_idss as $lids1){ 
$liveagents = App\VicidialLiveAgent::select('user','status')->where('closer_campaigns','like','%'.$lids1->key.'%')->get();
$perc=''; $label=''; $color='';
foreach ($liveagents as $lag) { 
    $perc .= round(100/count($liveagents)).','; 
    if ($lag->status=='PAUSED') { $color .= '"#f1b44c",'; $label .= '"'.ucfirst($lag->user).' - '.ucfirst($lag->status).'",';   }else{ $color .= '"#34c38f",'; $label .= '"'.ucfirst($lag->user).' - Ready",';  }
}
?>
options={chart:{height:320,type:"pie"},series:[<?php echo rtrim($perc, ", "); ?>],labels:[<?php echo rtrim($label, ", "); ?>],colors:[<?php echo rtrim($color, ", "); ?>],legend:{show:!0,position:"bottom",horizontalAlign:"center",verticalAlign:"middle",floating:!1,fontSize:"14px",offsetX:0},responsive:[{breakpoint:600,options:{chart:{height:240},legend:{show:!1}}}]};(chart=new ApexCharts(document.querySelector("#pie_chart{{$lids1->id}}"),options)).render();

<?php } 

$fromdate = date('Y-m-d');
$todate1 = date('Y-m-d', strtotime("+1 day", strtotime($fromdate)));

$liveagents1 = App\VicidialLiveAgent::select('user')->get();

$perc1=''; $perc2='';  $label1='';
$qsecs = 20;
$totalch = 0;
foreach($liveagents1 as $agent){ 
            $ainbound = App\VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('user',$agent->user)->count();

            $Slevel = App\VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->where('queue_seconds','<=',$qsecs)->where('user',$agent->user)->count(); 

            if ($ainbound != '0') {
            $inbperc = 100/$ainbound;
            $Slevelperc = $Slevel*$inbperc;
            $Slevelperc = number_format((float)$Slevelperc, 2, '.', '');
            }
            else{ $Slevelperc = 0; }    
            $label1 .= '"'.ucfirst($agent->user).'",';
            $perc1 .= floor($Slevelperc).',';
            $perc2 .= ucfirst($agent->user).' '.$perc1.'%,';
            $totalch += $Slevelperc;
}
?>

 
//options={chart:{height:350,type:"bar",toolbar:{show:!1}},plotOptions:{bar:{horizontal:!0}},dataLabels:{enabled:!1},series:[{data:[<?php echo rtrim($perc1, ", "); ?>]]}],colors:["#34c38f"],grid:{borderColor:"#f1f1f1"},xaxis:{categories:[<?php echo rtrim($label1, ", "); ?>]]}};(chart=new ApexCharts(document.querySelector("#radial_agent"),options)).render();


options={chart:{height:350,type:"bar",toolbar:{show:!1}},plotOptions:{bar:{horizontal:!0}},dataLabels:{enabled:!0},labels:[<?php echo rtrim($perc1, ", "); ?>],series:[{data:[<?php echo rtrim($perc1, ", "); ?>]}],colors:["#34c38f"],grid:{borderColor:"#f1f1f1"},xaxis:{categories:[<?php echo rtrim($label1, ", "); ?>]}};(chart=new ApexCharts(document.querySelector("#radial_agent"),options)).render();


</script>
@stop