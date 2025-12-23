@extends('layouts.master')
@section('title', 'Inquiry Details')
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
        <h4 class="mb-sm-0 font-size-18">Inquiry Leads</h4>
        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Home > </li>
                <li class="text-muted">Inquiry Details</li>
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
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>From Date</label>
                            <input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>To Date</label>
                            <input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>List ID</label>
                            <select class="form-control" name="listid" id="listid">
                                {!!App\VicidialLists::Options($listid)!!}
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>Main Inquiry</label>
                            <select class="form-control" name="category" id="category">
                                <option value="All">Select</option>
                                @foreach($enquirylists as $categories)
                                <option value="{{$categories->id_enquiry_category}}" @if($categories->id_enquiry_category == $category) selected="" @endif>{{$categories->category_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>Project</label>
                            <select class="form-control" name="project_id" id="project_id">
                                <option value="All">Select</option>
                                @foreach($group_lists as $lis)
                                <option value="{{$lis->id}}" @if($lis->id == $project_id) selected="" @endif>{{$lis->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6 mt-2">
                        <button type="button" class="btn btn-primary waves-effect waves-light mt-3 submitbtn">Search <i class="mdi mdi-arrow-right ms-1"></i></button>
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
        <div class="card-body table-responsive">
            <table id="datatable-buttons" class="table table-bordered">
                <thead>
                <tr>
                    <th class="align-middle">Enq #</th>
                    <th class="align-middle">Created at</th>
                    <th class="align-middle">Lead #</th>
                    <th class="align-middle">List #</th>
                    <th class="align-middle">Ingroup</th>
                    <th class="align-middle">Agent</th>
                    <th class="align-middle">Customer</th>
                    <th class="align-middle">Mobile</th>
                    <th class="align-middle">Type</th>
                    <th class="align-middle">MainCategory</th>
                    <th class="align-middle">Project</th>
                    <th class="align-middle">Description</th>
                </tr>
                </thead>           
                <tbody>
                @foreach ($enquiries as $app)
                <tr>
                    <td>{{$app->id}}</td>
                    <td>{{date('d/m/Y H:i:s',strtotime($app->created_at))}}</td>
                    <td>{{$app->leadid}}</td>
                    <td>{{App\VicidialLists::FindName($app->listid)}}</td>
                    <td>{{$app->ingroup}}</td>
                    <td>{{$app->agent}}</td>
                    <td>{{$app->customer}}</td>
                    <td>{{$app->mobile}}</td>
                    <td>{{$app->type}}</td>
                    <td>{{App\Enquiry::FindName($app->category_id)}}</td>
                    <td>{{App\Details::FindProjectName($app->project_id)}}</td>
                    <td>{{$app->description}}</td>
                </tr>
                @endforeach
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
<script type="text/javascript">
$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")});

$('.submitbtn').click(function() {
    var fdate = $("#fromdate").val();
    var todate = $("#todate").val();
    var listid = $("#listid").val();
    var category = $("#category").val();
    var submiturl = "{{url('/enquiries')}}/"+fdate+"/"+todate+"/"+listid+"/"+category+"/"+$("#project_id").val();
    window.location.href = submiturl;
});
</script>
@stop






