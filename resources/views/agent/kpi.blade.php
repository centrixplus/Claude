@extends('layouts.master')
@section('title', 'Agent Log Details')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
<h4 class="mb-sm-0 font-size-18">AgentTime Log Details</h4>

<div class="page-title-right">
    <ol class="breadcrumb m-0">
        <li class="text-muted">Agent Reports > </li>
        <li class="text-muted">Log Details</li>
    </ol>
</div>

</div>
</div>
</div>

<div class="modal fade transaction-detailModal myModal" tabindex="-1" role="dialog" aria-labelledby="transaction-detailModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="myModalLabel">Event Details</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="table-responsive">
    <table class="table align-middle table-nowrap mb-0">
    <thead class="table-light">
        <tr>
            <th>Event</th>
            <th>Event Time</th>
        </tr>
    </thead>
    <tbody class="event_log">
    </tbody>
    </table>
    </div>
</div>
</div>
</div>
</div>

<div class="row">
<div class="card overflow-hidden">
<div class="card-body pt-0">
<div class="row">
    <div class="col-sm-12 pt-3">
        <div class="row">
            <div class="col-lg-3">
                <div>
                    <label>From Date</label>
                    <input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
                </div>
            </div>
            <div class="col-lg-3">
                <div>
                    <label>To Date</label>
                    <input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
                </div>
            </div>
            <div class="col-lg-3">
                <div>
                    <label>Agent Name</label>
                    <select class="form-control show-tick" name="campaign" id="campaign">
                        <option value="All">Select</option>
                        @foreach($agents as $agent)
                        <option value="{{$agent->user}}" @if($agent->user == $user) selected @endif>{{$agent->full_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3 mt-3">
                <button type="button" class="btn btn-primary waves-effect waves-light" id="submitbtn">Search <i class="mdi mdi-arrow-right ms-1"></i></button>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">
    @if(!empty($agentname))<h4 class="text-dark text-center">{{$agentname}}</h4>@endif
    <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
        <thead>
            <tr>
                <tr>   
                    <th>Date</th>
                    <th>Login Time</th>
                    <th>Logout Time</th>
                    <th>Total</th>
                    <th>Talk</th>
                    <th>Pause</th>
                    <th>Dead</th>
                    <th>OverAll</th>
                    <th>Action</th>
                </tr>
            </tr>
        </thead>           
        <tbody>
            @if(!empty($agentlogs))
            @foreach($agentlogs as $log)
            <tr>
                <td>{{$log->date}}</td>
                <td>{{$log->login}}</td>
                <td>{{$log->logout}}</td>
                <td>{{$log->totalper}}% <p class="text-muted mb-0 font-size-11">{{App\Average::toMinutes($log->totalsec)}}</p> </td>
                <td>{{$log->talkper}}% <p class="text-muted mb-0 font-size-11">{{App\Average::toMinutes($log->talksec)}}</p> </td>
                <td>{{$log->pauseper}}% <p class="text-muted mb-0 font-size-11">{{App\Average::toMinutes($log->pausesec)}}</p> </td>
                <td>{{$log->deadper}}% <p class="text-muted mb-0 font-size-11">{{App\Average::toMinutes($log->deadsec)}}</p> </td>
                <td class="font-size-18">{{$log->totalper+$log->talkper+$log->pauseper+$log->deadper}}%</td>
                <td><a href="javascript:void(0);" class="btn btn-sm btn-outline-secondary  waves-light" data-bs-toggle="modal" data-bs-target="#myModal" onclick="getagentkpilogs('{{$log->id}}');">Edit</a></td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>


<div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="myModalLabel">Edit Details</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<form  action="{{url('/agentkpilogs/update')}}" method="post">
{{csrf_field()}}  
<div class="modal-body">
        <div class="row">
            <div class="col-lg-6 mb-3">
                <div>
                    <label>Total %</label>
                    <input class="form-control" type="text" value="" name="totalper" id="totalper" required="">
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div>
                    <label>Talk %</label>
                    <input class="form-control" type="text" value="" name="talkper" id="talkper" required="">
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div>
                    <label>Pause %</label>
                    <input class="form-control" type="text" value="" name="pauseper" id="pauseper" required="">
                </div>
            </div>
            <div class="col-lg-6 mb-3">
                <div>
                    <label>Dead %</label>
                    <input class="form-control" type="text" value="" name="deadper" id="deadper" required="">
                </div>
            </div>
            <input type="hidden" name="editid" id="editid" value="0">
        </div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
<button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
</div>
</form>
</div>
</div>
</div>


</div>
</div>
</div>


@stop
@section('ScriptPage')
<script src="{{asset('/assets')}}/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="{{asset('/assets')}}/libs/jszip/jszip.min.js"></script>
<script src="{{asset('/assets')}}/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="{{asset('/assets')}}/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script>
$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")});

$('#submitbtn').click(function() {
var fdate = $("#fromdate").val();
var todate = $("#todate").val();
var user = $("#campaign").val();
var submiturl = "{{url('/kpi-logs')}}/"+fdate+"/"+todate+"/"+user;
window.location.href = submiturl;
});

function getagentkpilogs(idval) {
    var agenturl = "{{url('/getagentkpilogs')}}/"+idval;
    $.getJSON(agenturl, function(data) {
        $("#editid").val(idval);
        $("#totalper").val(data.agentlog.totalper);
        $("#talkper").val(data.agentlog.talkper);
        $("#pauseper").val(data.agentlog.pauseper);
        $("#deadper").val(data.agentlog.deadper);
    });
}
</script>
@stop