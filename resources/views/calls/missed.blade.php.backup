@extends('layouts.master')
@section('title', 'Missed Calls')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Missed Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Call Logs > </li>
                <li class="text-muted">Missed Calls</li>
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
                            <label>Type</label>
                            <select class="form-control show-tick" name="type" id="type">
                            <option value="All">Select All</option>
                            <option value="Missed" @if($type == 'Missed') selected @endif>Missed</option>
                            <option value="CallBack" @if($type == 'CallBack') selected @endif>CallBack</option>
                            <option value="Answer" @if($type == 'Answer') selected @endif>Answer</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div>
                            <label>Campaign ID</label>
                            <select class="form-control show-tick" name="campaign" id="campaign">
                                {!!App\VicidialIngroup::Options($campaign)!!}
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 mt-3">
                        <div>
                            <label>Phone Number</label>
                            <input class="form-control" type="text" value="{{$phone}}" name="phone" id="phone">
                        </div>
                    </div>
                    <div class="col-lg-6 mt-3 float-end">
                        <button type="button" class="btn btn-primary waves-effect waves-light mt-3" id="submitbtn">Search <i class="mdi mdi-arrow-right ms-1"></i></button>
                        <button type="button" class="btn btn-outline-danger waves-effect waves-light mt-3" id="uploadbtn">Reset Missed Calls <i class="mdi mdi-repeat ms-1"></i></button>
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
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                    <tr>
                        <th>Lead #</th>
                        <th>Phone</th>
                        <th>Ingroup</th>
                        <th>Call Date</th>
                        <th>Status</th>
                        <th>Callback</th>
                        <th>User</th>
                        <th>List ID</th>
                        <th>Campaign ID</th>
                        <th>Length</th>
                    </tr>
                </thead>           
                <tbody>
                       {!!$divhtml!!}
                </tbody>
            </table>
        </div>
    </div>
</div> <!-- end col -->
</div> <!-- end row -->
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
    var phone = $("#phone").val(); if (phone == '') {phone = 'All';}
    var campaign = $("#campaign").val();
    var type = $("#type").val();
    var submiturl = "{{url('/missedcalls')}}/"+fdate+"/"+todate+"/"+phone+"/"+campaign+"/"+type+"/0";
    window.location.href = submiturl;
});

$('#uploadbtn').click(function() {
    var fdate = $("#fromdate").val();
    var todate = $("#todate").val();
    var phone = $("#phone").val(); if (phone == '') {phone = 'All';}
    var campaign = $("#campaign").val();
    var type = $("#type").val();
    var submiturl = "{{url('/missedcalls')}}/"+fdate+"/"+todate+"/"+phone+"/"+campaign+"/"+type+"/1";
    var confirm_result = confirm("Are you sure you want to Reset?"); 
    if(confirm_result == true) { window.location.href = submiturl; } 
});
</script>
@stop