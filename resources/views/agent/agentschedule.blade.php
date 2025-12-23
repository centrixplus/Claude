@extends('layouts.master')
@section('title', 'Agent Schedule Details')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Agent Schedule Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Agent Reports > </li>
                <li class="text-muted">Schedule Details</li>
            </ol>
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
            <h5 class="font-size-14 mt-4 mb-4">Agent Time <a href="javascript:void(0);" class="btn btn-sm btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addschtimes">Add Agent Timing</a></h5>
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                    <tr>
                        <th>Agent Name</th>
                        <th>Shift Name</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Action</th>
                    </tr>
                </thead>           
                <tbody>
                @foreach($agent_schedulelists as $agent)
                    <tr>
                        <td>{{$agent->agent_name}}</td>
                        <td>{{$agent->schedule_name}}</td>
                        <td>{{date("H:i A",strtotime($agent->starttime))}}</td>
                        <td>{{date("H:i A",strtotime($agent->endtime))}}</td>
                        <td><a href="{{url('agentscheduledelete')}}/{{$agent->id}}" class="btn btn-sm btn-danger"><i class="fa fa-trash-alt"></i></a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div> 
</div>

<div class="row">
<div class="col-lg-12">
<div class="card">
<div class="card-body">
<h4 class="card-title mb-4">Schedule Timings</h4>
<div class="table-responsive">
    <table class="table align-middle table-nowrap mb-0">
        <thead class="table-light">
            <tr>
                <th>Schedule Name</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
        @foreach($agent_schedules as $schtime)
            <tr>
                <td>{{$schtime->name}}</td>
                <td>{{date("H:i A",strtotime($schtime->starttime))}}</td>
                <td>{{date("H:i A",strtotime($schtime->endtime))}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
</div>
</div>

<div class="modal fade" id="addschtimes" tabindex="-1" aria-labelledby="subscribeModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content">
<div class="modal-header border-bottom-0">
<h5 class="modal-title" id="exampleModalFullscreenLabel">Agent Timing</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body px-0">
<div class="text-center mb-4">
<div class="row justify-content-center">
    <div class="col-xl-11">
        <form method="post" action="{{url('/agentschedulestore')}}">
        {{ csrf_field() }}
        <div class="mb-4 row">
            <label class="col-md-2 text-muted col-form-label">From:</label>
            <div class="col-md-4">
                <input type="date" name="fromdate" class="form-control" required>
            </div>
            <label class="col-md-2 text-muted col-form-label">To:</label>
            <div class="col-md-4">
                <input type="date" name="todate" class="form-control" required>
            </div>
        </div>
        <div class="mb-4 row">
            <label class="col-md-4 text-muted col-form-label">Shift Time</label>
            <div class="col-md-8">
                <select class="form-select" name="shiftid" required>
                    <option>Select</option>
                    @foreach($agent_schedules as $schle)
                    <option value="{{$schle->id}}">{{$schle->name}} @if($schle->id < 6) ({{date("H:i A",strtotime($schle->starttime))}} - {{date("H:i A",strtotime($schle->endtime))}})  @endif</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
        <div class="col-xl-12 col-sm-6">
        <h5 class="font-size-14 mt-4 mb-4">Agent Names</h5>
        <div class="" data-simplebar style="max-height: 250px;">
            @foreach($agents as $agnt)
            <div class="form-check mb-3">
                <input class="form-check-input" name="agents[]" value="{{$agnt->user}}" type="checkbox" id="agent{{$agnt->user}}">
                <label class="form-check-label" for="agent{{$agnt->user}}">
                    {{$agnt->full_name}}
                </label>
            </div>
            @endforeach
        </div>
        </div>
        </div>
        <div class="row">
        <div class="col-xl-12 col-sm-6 text-center">
            <button type="submit" class="btn btn-primary">Update Details</button>
        </div>
        </div>
        </form>
    </div>
</div>
</div>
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
var submiturl = "{{url('/agent-schedule')}}/"+fdate+"/"+todate+"/"+user;
window.location.href = submiturl;
});
</script>
@stop