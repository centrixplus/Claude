<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8" />
<title>Customer Info Centrixplus</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta content="Centrixplus - Callcenter CRM System" name="description" />
<meta content="Centrixplus" name="author" />
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="shortcut icon" href="{{asset('/assets')}}/images/favicon.ico">
<link href="{{asset('/assets')}}/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/css/icons.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
<style type="text/css">
    .selectnav .nav-link.active{ background-color: #009688; }
    .selectnav .nav-link{ color: #009688; border: 1px solid #009688; margin: 5px; }
    .select_hide{ display: none; }
    .select_show{ display: block; }
</style>
</head>
<body data-topbar="dark" data-layout="horizontal">
<div id="preloader">
<div id="status">
<div class="spinner-chase">
<div class="chase-dot"></div>
<div class="chase-dot"></div>
<div class="chase-dot"></div>
<div class="chase-dot"></div>
<div class="chase-dot"></div>
<div class="chase-dot"></div>
</div>
</div>
</div>
<div id="layout-wrapper">
<header id="page-topbar">
<div class="navbar-header">
<div class="d-flex">
<div class="navbar-brand-box">
<a href="#" class="logo logo-light" target="_blank">
<span class="logo-lg">
    <img src="{{asset('/assets')}}/images/logo-light.png" alt="" height="39">
</span>
</a>
</div>
<div class="d-lg-none text-center">
    <img src="{{asset('/assets')}}/images/logo-light.png" alt="" height="39">
</div>

</div>
<div class="d-flex">
<form class="app-search d-none d-lg-block">
<div class="position-relative">
<input type="text" class="form-control" placeholder="Search..." id="searchid">
<span class="bx bx-search-alt"></span>
</div>
</form>                                      
</div>
</div>
</header> 

<div class="main-content">
<div class="page-content mt-1">
<div class="container-fluid">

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
            <h4 class="font-size-18 text-center text-dark mt-4 mb-4">Agent & Scheduled Timings</h4>
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                <thead>
                    <tr>
                        <th>Agent Name</th>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                    </tr>
                </thead>           
                <tbody>
                @foreach($agent_schedulelists as $agent)
                    <tr>
                        <td>{{$agent->agent_name}}</td>
                        <td>{{date("d/m/Y",strtotime($agent->date))}}</td>
                        <td>{{date("l",strtotime($agent->date))}}</td>
                        <td>{{date("H:i A",strtotime($agent->starttime))}}</td>
                        <td>{{date("H:i A",strtotime($agent->endtime))}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div> 
</div>

</div>
</div>
</div>

</div>

<div class="rightbar-overlay"></div>

<script src="{{asset('/assets')}}/libs/jquery/jquery.min.js"></script>
<script src="{{asset('/assets')}}/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('/assets')}}/libs/metismenu/metisMenu.min.js"></script>
<script src="{{asset('/assets')}}/libs/simplebar/simplebar.min.js"></script>
<script src="{{asset('/assets')}}/libs/node-waves/waves.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
    $("#preloader").hide();
});

$('#submitbtn').click(function() {
var fdate = $("#fromdate").val();
var todate = $("#todate").val();
var user = $("#campaign").val();
var submiturl = "{{url('/agent_schedulelists')}}/"+fdate+"/"+todate+"/"+user;
window.location.href = submiturl;
});
</script>
</body>
</html>







