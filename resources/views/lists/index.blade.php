@extends('layouts.master')
@section('title', 'Lead Details')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    .form-check-label{ margin-right: 20px; margin-left: 5px; }
</style>
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Lead Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Dialer Leads > </li>
                <li class="text-muted">Leads Management</li>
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
                    <div class="col-lg-2">
                        <div>
                            <label>From Date</label>
                            <input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div>
                            <label>To Date</label>
                            <input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <div>
                            <label>Date By</label>
                            <select class="form-control show-tick" name="datetype" id="datetype">
                                <option @if($datetype == '1') selected @endif value="1">Modify Date</option>
                                <option @if($datetype == '2') selected @endif value="2">Entry Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div>
                            <label>List ID</label>
                            <select class="form-control" name="listid" id="listid">
                                {!!App\VicidialLists::Options($listid)!!}
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 d-none">
                        <div>
                            <label>Batch No.</label>
                            <select class="form-control" name="batchno" id="batchno">
                                <option value="All">All</option>
                            @foreach ($batches as $batch)
                                <option @if($batch->batchno == $batchno) selected @endif value="{{$batch->batchno}}">{{$batch->batchno}}</option>
                            @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-3">
                        <div>
                            <label>Status</label>
                            <div class="conditions"> 
                            <input class="form-check-input" type="checkbox" id="formAnswer" name="statuss[]" value="Answer" @if(strpos($status,'Answer') !== false) checked="" @endif><label class="form-check-label" for="formAnswer">Answer</label>

                            <input class="form-check-input" type="checkbox" id="formBusy" name="statuss[]" value="B" @if(strpos($status,'B') !== false) checked="" @endif><label class="form-check-label" for="formBusy">Busy</label>

                            <input class="form-check-input" type="checkbox" id="formNoAnswer" name="statuss[]" value="NA" @if(strpos($status,'NA') !== false) checked="" @endif><label class="form-check-label" for="formNoAnswer">NoAnswer</label>

                            <input class="form-check-input" type="checkbox" id="formDrop" name="statuss[]" value="DROP" @if(strpos($status,'DROP') !== false) checked="" @endif><label class="form-check-label" for="formDrop">DROP</label>

                            <input class="form-check-input" type="checkbox" id="formDialable" name="statuss[]" value="NEW" @if(strpos($status,'NEW') !== false) checked="" @endif><label class="form-check-label" for="formDialable">Dialable</label>
                            </div>
                            <input type="hidden" id="status" value="All">
                        </div>
                    </div>
                    <div class="col-lg-6 mt-3">
                        <button type="button"  data-action="search" class="btn btn-primary waves-effect waves-light mt-3 submitbtn">Search <i class="mdi mdi-arrow-right ms-1"></i></button>
                        <!-- <button type="button" data-action="clear" class="btn btn-danger waves-effect waves-light mt-3 submitbtn">Clear Lists <i class="mdi mdi-close ms-1"></i></button>
                        <button type="button" data-action="reset" class="btn btn-warning waves-effect waves-light mt-3 submitbtn">Reset Lists <i class="mdi mdi-repeat ms-1"></i></button> -->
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
                        <th>Lead ID</th>
                        <th>Entry Date</th>
                        <th>Modify Date</th>
                        <th>ListName</th>
                        <th>Status</th>
                        <th>Phone Number</th>
                        <th>User</th>
                        <th>CallerCount</th>
                    </tr>
                </thead>           
                <tbody>
                    @foreach ($dial_lists as $log)
                    <tr>
                        <td>{{$log->lead_id}}</td>
                        <td>{{$log->entry_date}}</td>
                        <td>{{$log->modify_date}}</td>
                        <td>{{$log->vicidialList ? $log->vicidialList->list_name : 'N/A'}}</td>
                        <td>{{App\VicidialList::Status($log->status)}}</td>
                        <td>{{$log->phone_number}}</td>
                        <td>{{$log->user}}</td>
                        <td>{{$log->called_count}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Pagination Links -->
            <div class="mt-3">
                {{ $dial_lists->appends([
                    'fromdate' => $fromdate,
                    'todate' => $todate,
                    'listid' => $listid,
                    'status' => $status,
                    'datetype' => $datetype,
                    'batchno' => $batchno
                ])->links() }}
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
<script type="text/javascript">
$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")});

$('.submitbtn').click(function() {
    var action = $(this).data("action");
    var submitid = 0;
    if(action == "reset"){ var confirm_result = confirm("Are you sure you want to Reset?"); if(confirm_result == true) { submitid = 1; } }
    else if(action == "clear"){ var confirm_result = confirm("Are you sure you want to Clear?"); if(confirm_result == true) { submitid = 1; } }
    else if(action == "search"){ submitid = 1; } 


    var values = [];
    var answers = document.getElementsByName("statuss[]");

    for (var i=0, iLen=answers.length; i<iLen; i++) {
        if (answers[i].checked) {
            values.push(answers[i].value);
        }
    }
    values = values.join(',');
    var answers2 = values.toString();

    if(answers2 == ''){ answers2 = 'All'; }
    $("#status").val(answers2);

    var fdate = $("#fromdate").val();
    var todate = $("#todate").val();
    var listid = $("#listid").val();
    var status = $("#status").val();
    var datetype = $("#datetype").val();
    var batchno = $("#batchno").val();
    var submiturl = "{{url('/leads')}}/"+fdate+"/"+todate+"/"+action+"/"+listid+"/"+status+"/"+datetype+"/"+batchno;
    if(submitid == "1"){ window.location.href = submiturl; }
});
</script>
@stop






