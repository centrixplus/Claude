@extends('layouts.master')
@section('title', 'List Upload Details')
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">List Upload Details</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Dialer Leads > </li>
                <li class="text-muted">Upload Lists</li>
            </ol>
        </div>

    </div>
</div>
</div>

<div class="row">
<div class="col-12">
    <div class="card">
        <div class="card-body">
                @if(session('alert'))
                    <div class="alert alert-success">{!! session('alert') !!}.</div>
                @endif
                <form  action="{{url('/autoupload/store')}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}  
                <div class="row clearfix">                   
                    <div class="col-sm-3"> 
                    <label>Campaign ID</label>
                    <select class="form-control show-tick" name="campaign" id="campaign">
                        {!!App\VicidialCampaign::Options('All')!!}
                    </select>
                    </div>                  
                    <div class="col-sm-3">
                    <label>List ID</label>
                    <select class="form-control show-tick" name="listid" id="listid">
                        {!!App\VicidialLists::Options('All')!!}
                    </select>
                    </div>               
                    <div class="col-sm-3">
                        <label>Batch No.</label>
                        <input type="text" name="batchno" class="form-control">
                    </div>              
                    <div class="col-sm-3">
                        <label>Choose File</label>
                        <input type="file" name="import_file" class="form-control">
                    </div>     
                <div class="col-sm-12 text-center"><br>
                <button type="submit" class="btn btn-raised btn-primary m-t-15 waves-effect" id="submitbtn"><i class="mdi mdi-upload ms-1"></i> Upload</button>
                </div>
                </div>
                </form>
        </div>
    </div>
</div>

@stop
@section('ScriptPage')
<script type="text/javascript">

$('.submitbtn').click(function() {
    var action = $(this).data("action");

    var campaign = $("#campaign").val();
    var status = $("#status").val();
    var listid = $("#listid").val();
    var submiturl = "{{url('/leadstatus')}}/"+campaign+"/"+status;
    window.location.href = submiturl;
});
</script>
@stop





