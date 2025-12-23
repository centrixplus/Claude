<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead class="table-secondary c-rowss">
            <tr>
                <th> Station</th>
                <th> UserID</th>
                <th> SessionID</th>
                <th> Status</th>
                <!-- <th width="25%"> Ingroups</th> -->
                <th class="c-rowss"> Campaign</th>
            </tr>
        </thead>
        <tbody>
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
        		<td>{{$live->extension}}</td>
        		<td>{{$live->user}}</td>
        		<td>{{$live->conf_exten}}</td>
        		<td><span class="badge font-size-12 @if($live->status=='CLOSER'||$live->status=='INCALL')bg-success @elseif($live->status=='PAUSED')bg-warning @elseif($live->status=='CLOSER')@else bg-info @endif">@if($live->status=='CLOSER')Ready @else{{$live->status}}@endif</span>{!!$pause_code!!}</td>
        		<!-- <td>{{$live->closer_campaigns}}</td> -->
        		<td class="c-rowss">{{$live->campaign_id}}</td>
        	</tr>
			@endforeach 
        	@else
        	<tr class="text-center"><td colspan="5">No live agents<td></tr>
			@endif
        </tbody>
    </table>
</div>