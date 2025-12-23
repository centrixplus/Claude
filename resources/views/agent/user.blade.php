@extends('layouts.master')
@section('title', 'Agent Details')
@section('pageBody')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Agent Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Masters > </li>
                <li class="text-muted">Agent Details</li>
            </ol>
        </div>

    </div>
</div>
</div>

<div class="row">
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-start">
                <h5 class="card-title mb-3 me-2">Agent List <button type="button" class="btn btn-outline-success waves-effect waves-light" onclick="showBox()">Add New Agent</button></h5>
                <div class="dropdown ms-auto">
                
                </div>
                 @if(session('alert'))
                    @if(session('alert')=="User Already Exist")
                        <div class="alert alert-danger">{!! session('alert') !!}.</div>
                    @else
                        <div class="alert alert-success">{!! session('alert') !!}.</div>
                    @endif
                    
                @endif
            </div>

            <div class="col-12" style="border: 1px solid; padding: 10px;margin:10px;display: none;" id="userbox">
                <center><h5>Create New User</h5></center>
                <form  action="{{url('/addagent')}}" method="post">
                {{csrf_field()}} 
                <div class="row">
                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>New User Number:</label>
                            <input class="form-control" type="text" placeholder="UserName" name="user" required="">
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>Password:</label>
                            <input class="form-control" type="text" placeholder="Password" name="pass" required="">
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>Full Name:</label>
                            <input class="form-control" type="text" placeholder="Name" name="full_name" required="">
                        </div>
                    </div>

                    <div class="col-lg-3 mb-3">
                        <div>
                            <label>Source User:</label>
                            <select class="form-control" name="source" required="">
                                <option value="">Select</option>
                                @foreach ($agents as $log)
                                    <option value="{{$log->user_id}}">{{$log->full_name}}</option> 
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-lg-5 mb-3"></div>
                    <div class="col-lg-3 mb-3">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
                    </div>
                </form>
                </div>
            </div>
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                    <tr>  
                        <th>Name</th>
                        <th>User Group</th>
                        <th>User Name</th>
                        <th>Password</th>
                        <th>Action</th>
                    </tr>
                </thead>           
                <tbody>
                    @foreach ($agents as $log)
                    <tr>
                        <td>{{$log->full_name}}</td>
                        @if($log->user_group=="---ALL---")
                        <td>All</td>
                        @else
                        <td>{{$log->user_group}}</td>
                        @endif
                        <td>{{$log->user}}</td>
                        <td>{{$log->pass}}</td>
                        <td>
                            <button type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light editbtn" data-bs-toggle="modal" data-id="{{$log->user_id }}" data-name="{{$log->full_name }}" data-user="{{$log->user }}" data-pass="{{$log->pass }}" data-bs-target="#myModal"><i class="mdi mdi-pencil"></i></button>

                            <a href="{{url('/agent')}}/{{$log->user_id}}/delete" class="btn btn-danger btn-sm btn-rounded waves-effect waves-light"><i class="mdi mdi-trash-can-outline"></i></a>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="myModalLabel">Edit Agent Details</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<form  action="{{url('/agent/update')}}" method="post">
{{csrf_field()}}  
<div class="modal-body">
        <div class="row">
            <div class="col-lg-12 mb-3">
                <div>
                    <label>Name:</label>
                    <input class="form-control" type="text" placeholder="Enter Name" name="full_name" id="full_name" required="">
                </div>
                <div>
                    <label>User Name:</label>
                    <input class="form-control" type="text" placeholder="Enter Name" name="user" id="user" required="">
                    <input type="hidden" name="user_id" id="user_id">
                </div>
                <div>
                    <label>Password:</label>
                    <input class="form-control" type="text" placeholder="Enter Name" name="pass" id="pass" required="">
                </div>
            </div>
        </div>
</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary waves-effect" data-bs-dismiss="modal">Close</button>
<button type="submit" class="btn btn-primary waves-effect waves-light">Submit</button>
</div>
</form>
</div><!-- /.modal-content -->
</div><!-- /.modal-dialog -->
</div><!-- /.modal -->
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

$('.editbtn').click(function() {
    var user_id = $(this).data("id");
    var full_name = $(this).data("name");
    var user = $(this).data("user"); 
    var pass = $(this).data("pass"); 
   
      $('#full_name').val(full_name);
      $('#user').val(user);
      $('#pass').val(pass);
      $('#user_id').val(user_id);
});
function showBox(){
    $('#userbox').show();
}
</script>
@stop






