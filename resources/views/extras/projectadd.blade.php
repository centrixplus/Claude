@extends('layouts.master')
@section('title', 'Project add')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<style type="text/css">
    .form-check-label{ margin-right: 20px; margin-left: 5px; }
</style>
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Project Create</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Project</li>
            </ol>
        </div>

    </div>
</div>
</div>

<div class="row">
<div class="card">
<div class="card-body">
<form  action="{{url('/project_store')}}" method="post">
{{csrf_field()}}  
    <div class="row">
    <div class="col-lg-6 mb-3">
        <div>
            <label>Name</label>
            <input class="form-control" type="text" placeholder="Enter Name" value="" name="name" required="">
        </div>
    </div>
    <div class="col-lg-6 mb-3">
        <div>
            <label>Ingroups</label>
            <select class="select2 form-control" name="ingroups[]" multiple="multiple" required>
                {!!App\VicidialIngroup::Options('All')!!}
            </select>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div>
            <label>Extension</label>
            <input class="form-control" type="text" value="" placeholder="Enter Prefix Extension" name="extension" required="">
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div>
            <label>Key</label>
            <input class="form-control" type="text" value="" placeholder="Enter Key Projectname" name="key" required="">
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <button type="submit" class="btn btn-primary waves-effect waves-light mt-3">Submit</button>
    </div>
    </div>
</form>
</div>
</div>
</div>

<div class="row">
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-start">
                <h5 class="card-title mb-3 me-2">Projects</h5>
            </div>
            @if(session('alert'))
                <div class="alert alert-success">{!! session('alert') !!}.</div>
            @endif
            <table id="datatable-buttons" class="table table-bordered">
                <thead>
                    <tr>  
                        <th>ID</th>
                        <th>Name</th>
                        <th>Ingroups</th>
                        <th>Extension</th>
                        <th>Key</th>
                        <th>Status</th>
                    </tr>
                </thead>           
                <tbody>
                    @foreach ($list_idss as $log)
                    <tr>
                        <td>{{$log->id}}</td>
                        <td>{{$log->name}}</td>
                        <td class="text-truncate">{{substr($log->ingroups,0,30)}}</td>
                        <td>{{$log->extension}}</td>
                        <td>{{$log->key}}</td>
                        <td>@if($log->active_status == '0') <a href="{{url('/changestatusproject')}}/{{$log->id}}/1" class="btn btn-sm btn-success waves-effect waves-light"> Active</a> @elseif($log->active_status == '1') <a href="{{url('/changestatusproject')}}/{{$log->id}}/0" class="btn btn-sm btn-danger waves-effect waves-light"> In Active</a> @endif</td>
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


<script src="{{asset('/assets')}}/libs/select2/js/select2.min.js"></script>

<!-- form advanced init -->
<script src="{{asset('/assets')}}/js/pages/form-advanced.init.js"></script>
<script type="text/javascript">
$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")});
</script>
@stop