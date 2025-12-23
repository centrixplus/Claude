@extends('layouts.master')
@section('title', 'Incoming Recordings')
@section('StylePage')
@stop
@section('pageBody')
@if(!empty($dial_log))
<div class="row">
<h4 class="text-center py-3 mb-0 bg-soft bg-primary">Evaluation Sheet - {{ucfirst($call_type)}} @if(!empty($evaluation)) <a href="{{url('/evaluationexport')}}/{{$evaluation->id}}" class="btn btn-primary btn-sm waves-effect mx-5">Export</a>@endif</h4>
<div class="card overflow-hidden">
<div class="card-body">
<form  action="{{url('/evaluationrecords/store')}}" method="post" enctype="multipart/form-data">
{{csrf_field()}}  
<?php $wav_url =App\VicidialRecord::FindURLRCD($leadid,'0'); ?>
@if(!empty($wav_url))
<div class="mb-3 row">
<label for="example-text-input" class="col-md-3 col-form-label">Recording:</label>
<div class="col-md-9">
    <audio controls style="width: 100%;">
      <source src="{{$wav_url}}" type="audio/mpeg"> Your browser does not support the audio element.
    </audio>
</div>
</div>
@endif

<div class="mb-3 row">
<label for="example-text-input" class="col-md-3 col-form-label">Evaluator Name:</label>
<div class="col-md-9">
    <input class="form-control" type="text" @if(!empty($evaluation)) value="{{$evaluation->evaluator}}" @endif name="evaluator" placeholder="Enter Your Name">
</div>
</div>

<div class="mb-3 row">
<label for="example-text-input" class="col-md-3 col-form-label">Agent Name:</label>
<div class="col-md-9">
    <input class="form-control" type="text" value="{{$dial_log->user}}" name="agent">
    <input type="hidden" value="{{$dial_log->call_date}}" name="call_date">
</div>
</div>

<div class="mb-3 row">
<label for="example-text-input" class="col-md-3 col-form-label">File Reference Number:</label>
<div class="col-md-9">
    <input class="form-control" type="text" value="{{$dial_log->phone_number}}" name="mobile">
</div>
</div>

<div class="table-responsive">
<table class="table align-middle table-nowrap mb-0">
<thead>
    <tr class="table-light">
        <th>Opening</th>
        <th>Score (1-3)</th>
        <th>Comments</th>
    </tr>
</thead>
<tbody>
    @foreach($types as $type)
    <tr>
        <td>@if($call_type == 'outbound') {{$type->name}} @else {{$type->name2}} @endif</td>
        @if(empty($evaluation))
        <td>
            <select class="form-control change_field" name="field{{$type->id}}" id="field{{$type->id}}">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
        </td>
        <td><input type="text" class="form-control" name="field{{$type->id}}d"><input type="hidden" name="editid" value="0"></td>
        @else
        <?php $desc = 'field'.$type->id.'d'; $opt = 'field'.$type->id; ?>
        <td>
            <select class="form-control change_field" name="field{{$type->id}}" id="field{{$type->id}}">
                <option value="1" @if($evaluation->$opt == '1') selected @endif>1</option>
                <option value="2" @if($evaluation->$opt == '2') selected @endif>2</option>
                <option value="3" @if($evaluation->$opt == '3') selected @endif>3</option>
            </select>
        </td>
        <td><input type="text" class="form-control" value="{{$evaluation->$desc}}" name="field{{$type->id}}d"><input type="hidden" name="editid" value="{{$evaluation->id}}"></td>
        @endif
    </tr>
    @if($type->id == 10)
    <tr>
        <td colspan="2"><span class="float-end text-dark">Total Score (%)</span></td>
        <td><input type="text" class="form-control" @if(!empty($evaluation)) value="{{$evaluation->open_score}}" @endif name="open_score" id="open_score" readonly></td>
    </tr>
    <tr class="table-light">
        <th colspan="3">Knowledge</th>
    </tr>
    @elseif($type->id == 14)
    <tr>
        <td colspan="2"><span class="float-end text-dark">Total Score (%)</span></td>
        <td><input type="text" class="form-control" @if(!empty($evaluation)) value="{{$evaluation->knw_score}}" @endif name="knw_score" id="knw_score" readonly></td>
    </tr>
    <tr class="table-light">
        <th colspan="3">Closing</th>
    </tr>
    @elseif($type->id == 16)
    <tr>
        <td colspan="2"><span class="float-end text-dark">Total Score (%)</span></td>
        <td><input type="text" class="form-control" @if(!empty($evaluation)) value="{{$evaluation->close_score}}" @endif name="close_score" id="close_score" readonly></td>
    </tr>
    @endif
    @endforeach
    <tr>
        <td colspan="2"><span class="float-end text-dark">OverAll Score (%)</span></td>
        <td><input type="text" class="form-control" @if(!empty($evaluation)) value="{{$evaluation->overall_score}}" @endif name="overall_score" id="overall_score" readonly></td>
    </tr>
</tbody>
</table>
</div>
<input type="hidden" name="leadid" value="{{$leadid}}">
<input type="hidden" name="call_type" value="{{$call_type}}">
<div class="col-12 text-center mt-4">
    <button type="submit" class="btn btn-primary waves-effect">Submit Details</button>
</div>
</form>
</div>
</div>
</div>
@endif
@stop
@section('ScriptPage')
<script>
$('.change_field').change(function() {
    var open = 0;
    var knw = 0;
    var close = 0;
    for (var i = 1; i <= 10; i++) { open += parseInt($("#field"+i).val()); }
    var per30 = 100/30; $("#open_score").val((open*per30).toFixed(2));
    for (var i = 11; i <= 14; i++) { knw += parseInt($("#field"+i).val()); }
    var per12 = 100/12; $("#knw_score").val((knw*per12).toFixed(2));
    for (var i = 15; i <= 16; i++) { close += parseInt($("#field"+i).val()); }
    var per6 = 100/6; $("#close_score").val((close*per6).toFixed(2));
    
    var openper = 40/30; openper = open*openper;
    var knwper = 40/12; knwper = knw*knwper;
    var closeper = 20/6; closeper = close*closeper;
    $("#overall_score").val((openper+knwper+closeper).toFixed(2));
});
</script>
@stop