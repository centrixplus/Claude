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
    body[data-layout=horizontal] .page-content { margin-top: 10px; }
    .selectnav .nav-link.active{ background-color: #009688; }
    .selectnav .nav-link{ color: #009688; border: 1px solid #009688; margin: 5px; }
    .select_hide{ display: none; }
    .select_show{ display: block; }
</style>
</head>
<body data-topbar="dark" data-layout="horizontal">
<div id="preloader" style="display:none;">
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

<button type="button" class="btn btn-sm px-3 font-size-16 d-lg-none header-item waves-effect waves-light" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content">
<i class="fa fa-fw fa-bars"></i>
</button>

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
<div class="page-content">
<div class="container-fluid" style="max-width: 100%;">

<div class="row">
<div class="col-md-12"><div class="row mt-2">
<div class="col-sm-12">
<form method="POST" action="{{ url('/customercec/enqstore') }}" autocomplete="off">
{!! csrf_field() !!}
<div class="card overflow-hidden">
<div class="card-body pt-0">
    <div class="pt-2">
        <div class="row">
        <div class="col-4"><h4 class="card-title mb-2 mt-3">Customer Info</h4></div>
        <div class="col-8 ms-auto"><ul class="nav nav-pills cuslists" style="float: right;"></ul></div>
        <div class="dropdown-divider"></div>
            <div class="col-md-2 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable cusinfo" name="customer" id="customer" placeholder="Enter Name" value="">
            <label for="floatingnameInput" class="text-muted">Full Name</label>
            </div>
            </div>
            <div class="col-md-2 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" id="mobile" placeholder="Enter Mobile" value="{{$mobile}}" readonly>
            <label for="floatingnameInput" class="text-muted">Mobile Number</label>
            </div>
            </div>
            <div class="col-md-2 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" name="email" id="email" placeholder="Enter Email address" value="">
            <label for="floatingnameInput" class="text-muted">Email address</label>
            </div>
            </div>
            <div class="col-md-6 mb-3">
            <div class="form-floating mb-1">
            <input type="text" class="form-control form-editable" name="address" id="address" placeholder="Enter Alternate Mobile" value="">
            <label for="floatingnameInput" class="text-muted">Address</label>
            </div>
            </div>
        </div>
    </div>
</div>
</div> 
</div>
<div class="col-sm-12">

<div class="card overflow-hidden">
<div class="card-body pt-0">
<h4 class="card-title my-3">Add Enquiry <span class="badge badge-pill badge-soft-success font-size-14 me-3" style="float: right;">{{$project_name}}</span></h4>
<div class="dropdown-divider"></div>
<div class="col-sm-12">
    <div class="pt-2"> 
        <div class="row">
            @if($ctype=='1')
            <div class="col-lg-3 mb-2 enquiry_subcategory">
                <div>
                    <label class="form-label enqsubname text-primary">Select type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="New">New</option>
                        <option value="Old">Old</option>
                    </select>
                </div>
            </div>
            @else
            <div class="col-lg-3 mb-2 enquiry_subcategory">
                <div>
                    <label class="form-label enqsubname text-primary">Select type</label>
                    <select class="form-select" id="type" name="type">
                        <option value="Answer">Answer</option>
                        <option value="No Answer">No Answer</option>
                    </select>
                </div>
            </div>
            @endif
            <div class="col-lg-3 mb-2 enquiry_category">
                <div>
                    <label class="form-label text-primary">Main Category</label>
                    <select class="form-select" id="category_id" name="category_id" required="">
                        <option value="">Select</option>
                        @foreach($enquiry_categories as $categories)
                        <option value="{{$categories->id_enquiry_category}}">{{$categories->category_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3 mb-2 enquiry_subcategory">
                <div>
                    <label class="form-label enqsubname text-primary">Select Department</label>
                    <?php $deprts = DB::table('enq_departments')->where('delete_status',0)->get(); ?>
                    <select class="form-select" id="department" name="department">
                        <option value="">Select</option>
                        @foreach($deprts as $dprt)
                            <option value="{{$dprt->name}}">{{$dprt->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3 mb-2 enquiry_subcategory">
                <div>
                    <label class="form-label enqsubname text-primary">Select Project</label>
                    <?php $projectss = DB::table('group_lists')->where('delete_status',0)->get(); ?>
                    <select class="form-select" id="project_id" name="project_id" required>
                        <option value="">Select</option>
                        @foreach($projectss as $prjt)
                            <option value="{{$prjt->id}}" @if($prjt->id==$project_id) selected @endif>{{$prjt->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-lg-3 mb-2 mt-1">
                <div>
                    <textarea class="form-control" type="text" name="description" placeholder="Enter Description..."></textarea>
                </div>
            </div>
            <div class="col-lg-3 text-center">
                <button type="submit" class="btn btn-primary w-md mt-3">Submit</button>
            </div>
            <input type="hidden" name="mobile" value="{{$mobile}}">
            <input type="hidden" name="listid" value="{{$listid}}">
            <input type="hidden" name="leadid" value="{{$leadid}}">
            <input type="hidden" name="ingroup" value="{{$ingroup}}">
            <input type="hidden" name="agent" id="agent" value="{{$agent}}">
        </div>
    </div>
</div>
</div>
</form>
</div>

</div>

<div class="col-sm-12">
<div class="card overflow-hidden mt-3">
<div class="card-body pt-0">
<h4 class="card-title mb-2 mt-3">Enquiry Lists</h4>
<div class="dropdown-divider"></div>
<div class="table-responsive">
<table class="table align-middle table-striped mb-0">
<thead class="table-light">
    <tr>
        <th class="align-middle">Enq #</th>
        <th class="align-middle">Created at</th>
        <th class="align-middle">Lead #</th>
        <th class="align-middle">Ingroup</th>
        <th class="align-middle">Agent</th>
        <th class="align-middle">Customer</th>
        <th class="align-middle">Type</th>
        <th class="align-middle">MainCategory</th>
        <th class="align-middle">Description</th>
    </tr>
</thead>
<tbody class="enqhtml"></tbody>
</table>
</div>
</div>
</div>
</div>

</div>

</div>
</div>

</div>
</div>
</div>

</div>

<div class="right-bar">
<div data-simplebar class="h-100">
<div class="rightbar-title d-flex align-items-center px-3 py-4">

<h5 class="m-0 me-2">Settings</h5>

<a href="javascript:void(0);" class="right-bar-toggle ms-auto">
<i class="mdi mdi-close noti-icon"></i>
</a>
</div>

<!-- Settings -->
<hr class="mt-0" />
<h6 class="text-center mb-0">Choose Layouts</h6>

<div class="p-4">
<div class="mb-2">
<img src="{{asset('/assets')}}/images/layouts/layout-1.jpg" class="img-thumbnail" alt="layout images">
</div>

<div class="form-check form-switch mb-3">
<input class="form-check-input theme-choice" type="checkbox" id="light-mode-switch" checked>
<label class="form-check-label" for="light-mode-switch">Light Mode</label>
</div>

<div class="mb-2">
<img src="{{asset('/assets')}}/images/layouts/layout-2.jpg" class="img-thumbnail" alt="layout images">
</div>
<div class="form-check form-switch mb-3">
<input class="form-check-input theme-choice" type="checkbox" id="dark-mode-switch">
<label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
</div>

<div class="mb-2">
<img src="{{asset('/assets')}}/images/layouts/layout-3.jpg" class="img-thumbnail" alt="layout images">
</div>
<div class="form-check form-switch mb-3">
<input class="form-check-input theme-choice" type="checkbox" id="rtl-mode-switch">
<label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
</div>

<div class="mb-2">
<img src="{{asset('/assets')}}/images/layouts/layout-4.jpg" class="img-thumbnail" alt="layout images">
</div>
<div class="form-check form-switch mb-5">
<input class="form-check-input theme-choice" type="checkbox" id="dark-rtl-mode-switch">
<label class="form-check-label" for="dark-rtl-mode-switch">Dark RTL Mode</label>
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
    getenquiries();
});

function getenquiries() {
    var getenquiriesurl = "{{url('/getenquiries')}}/{{$mobile}}";
    $.getJSON(getenquiriesurl, function(data) {
            $(".enqhtml").html(data.enqhtml);
    });
}

$('.btnsearch').click(function() {
    var searchby = $(this).data("action");
    $(".searchby").html(searchby);
    var searchid = $("#searchid").val();
    if (searchid == '') {searchid = '0'; }
    searchid = searchid.replace("/", "__"); 
    if (searchby == 'mobile') {
        var seachurl = "{{url('/customercec')}}/"+searchid+"/{{$listid}}/{{$leadid}}/0";
    }
    else if (searchby == 'chassis') {
        var seachurl = "{{url('/customerchassissearch')}}/"+searchid+"/{{$listid}}/{{$leadid}}";
    }
    else if (searchby == 'regno') {
        var seachurl = "{{url('/customerregsearch')}}/"+searchid+"/{{$listid}}/{{$leadid}}";
    }
    window.location.href = seachurl;
});
</script>
</body>
</html>







