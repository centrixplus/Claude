@extends('layouts.master')
@section('title', 'New Missed Calls Report')
@section('pageBody')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
.stat-card {border-radius: 12px; border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.12); transition: all 0.3s ease;}
.stat-card:hover {transform: translateY(-8px); box-shadow: 0 6px 20px rgba(0,0,0,0.18);}
.stat-icon {width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px;}
.filter-card {border-radius: 12px; background: rgba(248, 249, 250, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(0,0,0,0.08); box-shadow: 0 3px 10px rgba(0,0,0,0.08);}
.filter-card .form-control, .filter-card .form-select {border-radius: 8px; border: 1px solid #dee2e6; background: white;}
.filter-card label {color: #495057; font-weight: 600;}
.filter-card h5 {color: #212529;}
.table-card {border-radius: 10px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.08);}
.badge-missed {background: #dc3545; color: white; padding: 6px 12px; border-radius: 15px;}
.badge-callback {background: #ffc107; color: #000; padding: 6px 12px; border-radius: 15px;}
.badge-answer {background: #28a745; color: white; padding: 6px 12px; border-radius: 15px;}
.quick-filter {transition: all 0.3s ease; font-weight: 500; background: white; border: 1px solid #dee2e6; color: #495057;}
.quick-filter:hover {transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.15); background: #f8f9fa;}
.quick-filter:active, .quick-filter.active {background: #667eea; color: white; border-color: #667eea; transform: scale(0.95);}
#customRangeSection {display: none;}
.table {font-size: 14px;}
.table thead th {font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;}
.table tbody td {font-size: 14px; padding: 12px 8px;}
.badge-ingroup {padding: 8px 14px; border-radius: 20px; font-weight: 600; font-size: 13px; color: white;}
</style>
<script>
// Generate consistent color for each ingroup
function getIngroupColor(ingroup) {
    var colors = [
        '#2563eb', '#7c3aed', '#db2777', '#dc2626', '#ea580c',
        '#d97706', '#059669', '#0891b2', '#4f46e5', '#be185d',
        '#0d9488', '#1d4ed8', '#7e22ce', '#c026d3', '#9333ea',
        '#0284c7', '#0369a1', '#be123c', '#0f766e', '#1e40af'
    ];
    var hash = 0;
    for (var i = 0; i < ingroup.length; i++) {
        hash = ingroup.charCodeAt(i) + ((hash << 5) - hash);
    }
    return colors[Math.abs(hash) % colors.length];
}
</script>
@stop

<div class="row">
<div class="col-12">
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
<h4 class="mb-sm-0 font-size-20"><i class="bx bx-phone-off me-2"></i>Missed Calls Dashboard</h4>
<div class="page-title-right">
<ol class="breadcrumb m-0">
<li class="breadcrumb-item"><a href="javascript: void(0);">Call Logs</a></li>
<li class="breadcrumb-item active">Missed Calls Report</li>
</ol>
</div>
</div>
</div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #dc3545; color: white;">
<i class="bx bx-phone-off"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Total Missed</p>
<h3 class="mb-0" id="totalMissed">0</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #ffc107; color: white;">
<i class="bx bx-phone-incoming"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Callbacks</p>
<h3 class="mb-0" id="totalCallbacks">0</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #28a745; color: white;">
<i class="bx bx-phone-call"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Answered</p>
<h3 class="mb-0" id="totalAnswered">0</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #17a2b8; color: white;">
<i class="bx bx-list-ul"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Total Calls</p>
<h3 class="mb-0" id="totalCalls">0</h3>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Filter Card -->
<div class="row mb-4">
<div class="col-12">
<div class="card filter-card">
<div class="card-body">
<h5 class="mb-3"><i class="bx bx-filter-alt me-2"></i>Filter Options</h5>

<!-- Quick Filter Buttons -->
<div class="row mb-3">
<div class="col-12">
<div class="d-flex flex-wrap gap-3 mb-3">
<button type="button" class="btn btn-light btn-lg quick-filter" data-range="today">
<i class="bx bx-calendar-event me-2"></i>Today
</button>
<button type="button" class="btn btn-light btn-lg quick-filter" data-range="yesterday">
<i class="bx bx-calendar-minus me-2"></i>Yesterday
</button>
<button type="button" class="btn btn-light btn-lg quick-filter" data-range="last7days">
<i class="bx bx-calendar-week me-2"></i>Last 7 Days
</button>
<button type="button" class="btn btn-warning btn-lg" id="customRangeBtn">
<i class="bx bx-customize me-2"></i>Custom Range
</button>
</div>
</div>
</div>

<!-- Custom Date Range and Filters -->
<div id="customRangeSection">
<hr class="border-light">
</div>

<div class="row g-3">
<div class="col-md-3">
<label for="fromdate"><i class="bx bx-calendar me-1"></i>From Date</label>
<input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
</div>
<div class="col-md-3">
<label for="todate"><i class="bx bx-calendar-check me-1"></i>To Date</label>
<input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
</div>
<div class="col-md-2">
<label for="type"><i class="bx bx-category me-1"></i>Type</label>
<select class="form-select" name="type" id="type">
<option value="All">All Types</option>
<option value="Missed" @if($type == 'Missed') selected @endif>Missed</option>
<option value="CallBack" @if($type == 'CallBack') selected @endif>CallBack</option>
<option value="Answer" @if($type == 'Answer') selected @endif>Answer</option>
</select>
</div>
<div class="col-md-2">
<label for="campaign"><i class="bx bx-bullseye me-1"></i>Campaign</label>
<select class="form-select" name="campaign" id="campaign">
{!!App\VicidialIngroup::Options($campaign)!!}
</select>
</div>
<div class="col-md-2">
<label for="phone"><i class="bx bx-phone me-1"></i>Phone</label>
<input class="form-control" type="text" value="{{$phone}}" name="phone" id="phone" placeholder="Enter phone">
</div>
<div class="col-12">
<button type="button" class="btn btn-primary btn-lg px-5 me-2" id="submitbtn">
<i class="bx bx-search-alt me-1"></i>Search
</button>
<button type="button" class="btn btn-outline-secondary btn-lg px-4 me-2" id="clearBtn">
<i class="bx bx-x me-1"></i>Clear Filters
</button>
<button type="button" class="btn btn-danger btn-lg px-4" id="uploadbtn">
<i class="bx bx-refresh me-1"></i>Reset Missed Calls
</button>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Data Table -->
<div class="row">
<div class="col-12">
<div class="card table-card">
<div class="card-body">
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
<h5 class="card-title mb-0"><i class="bx bx-list-ul me-2"></i>Call Details</h5>
</div>
<div class="table-responsive">
<table id="datatable-buttons" class="table table-hover align-middle table-sm">
<thead class="table-light">
<tr>
<th><i class="bx bx-phone"></i> Phone</th>
<th><i class="bx bx-category"></i> Ingroup</th>
<th><i class="bx bx-calendar"></i> Call Date</th>
<th><i class="bx bx-info-circle"></i> Status</th>
<th><i class="bx bx-flag"></i> Callback</th>
<th><i class="bx bx-user"></i> User</th>
<th><i class="bx bx-bullseye"></i> Campaign</th>
<th><i class="bx bx-time"></i> Length</th>
</tr>
</thead>
<tbody>
{!!$divhtml!!}
</tbody>
</table>
</div>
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
<script>
$(document).ready(function(){
// Initialize DataTable
var table = $('#datatable-buttons').DataTable({
lengthChange: true,
pageLength: 10,
deferRender: true,
processing: false,
buttons: [
{extend: 'excel', text: '<i class="bx bx-spreadsheet"></i> Excel', className: 'btn btn-success btn-sm'},
{extend: 'pdf', text: '<i class="bx bxs-file-pdf"></i> PDF', className: 'btn btn-danger btn-sm'},
{extend: 'print', text: '<i class="bx bx-printer"></i> Print', className: 'btn btn-info btn-sm'}
],
order: [[2, 'desc']],
language: {
search: "<i class='bx bx-search'></i> Search:",
lengthMenu: "Show _MENU_ entries",
info: "Showing _START_ to _END_ of _TOTAL_ calls"
},
dom: 'Bfrtip',
drawCallback: function() {
colorizeIngroups();
}
});
table.buttons().container().appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');

// Calculate statistics from table
updateStatistics();

// Apply colors to ingroup badges
colorizeIngroups();

// Quick Date Filter functionality
$('.quick-filter').click(function() {
var range = $(this).data('range');
var fromDate = '';
var toDate = '';
var today = new Date();
var year = today.getFullYear();
var month = String(today.getMonth() + 1).padStart(2, '0');
var day = String(today.getDate()).padStart(2, '0');

if (range === 'today') {
fromDate = toDate = year + '-' + month + '-' + day;
} else if (range === 'yesterday') {
var yesterday = new Date(today);
yesterday.setDate(yesterday.getDate() - 1);
var yYear = yesterday.getFullYear();
var yMonth = String(yesterday.getMonth() + 1).padStart(2, '0');
var yDay = String(yesterday.getDate()).padStart(2, '0');
fromDate = toDate = yYear + '-' + yMonth + '-' + yDay;
} else if (range === 'last7days') {
var last7 = new Date(today);
last7.setDate(last7.getDate() - 7);
var l7Year = last7.getFullYear();
var l7Month = String(last7.getMonth() + 1).padStart(2, '0');
var l7Day = String(last7.getDate()).padStart(2, '0');
fromDate = l7Year + '-' + l7Month + '-' + l7Day;
toDate = year + '-' + month + '-' + day;
}

$('#fromdate').val(fromDate);
$('#todate').val(toDate);
$('#submitbtn').click();
});

// Custom Range Button
$('#customRangeBtn').click(function() {
$('#customRangeSection').slideToggle();
$(this).toggleClass('active');
});

// Search button
$('#submitbtn').click(function() {
var fdate = $("#fromdate").val();
var todate = $("#todate").val();
var phone = $("#phone").val(); if (phone == '') {phone = 'All';}
var campaign = $("#campaign").val();
var type = $("#type").val();
var submiturl = "{{url('/newmissedcalls')}}/"+fdate+"/"+todate+"/"+phone+"/"+campaign+"/"+type+"/0";
window.location.href = submiturl;
});

// Clear filters button
$('#clearBtn').click(function() {
window.location.href = "{{url('/newmissedcalls')}}";
});

// Reset missed calls button
$('#uploadbtn').click(function() {
var fdate = $("#fromdate").val();
var todate = $("#todate").val();
var phone = $("#phone").val(); if (phone == '') {phone = 'All';}
var campaign = $("#campaign").val();
var type = $("#type").val();
var submiturl = "{{url('/newmissedcalls')}}/"+fdate+"/"+todate+"/"+phone+"/"+campaign+"/"+type+"/1";
var confirm_result = confirm("Are you sure you want to Reset Missed Calls? This will update call statuses.");
if(confirm_result == true) { window.location.href = submiturl; }
});
});

// Function to calculate and update statistics
function updateStatistics() {
var table = $('#datatable-buttons').DataTable();
var data = table.rows().data();
var totalMissed = 0;
var totalCallbacks = 0;
var totalAnswered = 0;

for (var i = 0; i < data.length; i++) {
var callbackCell = data[i][4]; // Callback column (updated after removing Lead# column)
if (callbackCell && callbackCell.includes('Missed')) {
totalMissed++;
} else if (callbackCell && (callbackCell.includes('CallBack') || callbackCell.includes('Call Back'))) {
totalCallbacks++;
} else if (callbackCell && callbackCell.includes('Answer')) {
totalAnswered++;
}
}

$('#totalMissed').text(totalMissed);
$('#totalCallbacks').text(totalCallbacks);
$('#totalAnswered').text(totalAnswered);
$('#totalCalls').text(data.length);
}

// Function to colorize ingroup badges
function colorizeIngroups() {
$('#datatable-buttons tbody tr').each(function() {
var ingroupBadge = $(this).find('td:eq(1) .badge');
if (ingroupBadge.length > 0) {
var ingroupText = ingroupBadge.text().trim();
var color = getIngroupColor(ingroupText);
ingroupBadge.css('background', color);
ingroupBadge.addClass('badge-ingroup');
ingroupBadge.removeClass('badge-soft-info');
}
});
}
</script>
@stop
