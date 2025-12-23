@extends('layouts.master')
@section('title', 'List Outbound Details')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">List Outbound Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Outbound Leads > </li>
                <li class="text-muted">Lists Outbounds</li>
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
            <div class="d-flex flex-wrap align-items-start">
                <h5 class="card-title mb-3 me-2">Outbound Call Lists Summary</h5>
            </div>
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                    <tr>
                      <th>#</th>
                      <th>ListName</th>
                      <th>Attempts</th>
                      <th>Connected</th>
                      <th>Answer</th>
                      <th>InCall</th>
                      <th>Drop</th>
                      <th>No Answer</th>
                      <th>Rejected</th>
                    </tr>
                </thead>           
                <tbody>
                  @foreach($list_idss as $log)
                  <tr>
                    <td>{{$log->list_id}}</td>
                    <td>{{$log->list_name}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('length_in_sec','>','0')->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('status','Answer')->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('status','INCALL')->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('status','DROP')->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('status','NA')->count()}}</td>
                    <td>{{App\VicidialLog::whereBetween('call_date',[$fromdate, $todate1])->where('list_id',$log->list_id)->where('status','B')->count()}}</td>
                  </tr>
                  @endforeach
                </tbody>
            </table>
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
    var submiturl = "{{url('/leadoutbounds')}}/"+fdate+"/"+todate;
    window.location.href = submiturl;
});
</script>
@stop




