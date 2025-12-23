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
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal --> 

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
                    <th>Wait</th>
                    <th>Break</th>
                    <th>Pause</th>
                    <th>Dispo</th>
                    <th>Dead</th>
                </tr>
            </tr>
        </thead>           
        <tbody>
                    {!!$divhtml!!}
        </tbody>
    </table>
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
var campaign = $("#campaign").val();
var submiturl = "{{url('/agent-logs')}}/"+fdate+"/"+todate+"/"+campaign;
window.location.href = submiturl;
});

function getagentlogs(date,user) {
    var agenturl = "{{url('/getagentlogs')}}/"+date+"/"+user;
      $.getJSON(agenturl, function(data) {
        $(".event_log").html(data.divhtml);
        $("#myModalLabel").html('Event Details - '+user+' - '+date);
        $('.myModal').modal('show');
      });
}
</script>
@stop