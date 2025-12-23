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
    <td class="pdiv-{{$live->user}}">@foreach($list_idss as $prj)@if(str_contains($live->closer_campaigns, $prj->key)==true)<span class="badge ms-2 font-size-12 bg-secondary">{{$prj->name}}</span>@endif @endforeach</td>
    <td>{{$live->campaign_id}}</td>
</tr>
@endforeach 
@else
<tr class="text-center"><td colspan="5">No live agents<td></tr>
@endif