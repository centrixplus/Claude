@extends('layouts.master')
@section('title', 'Agent Pause Dashboard')
@section('pageBody')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
.stat-card {border-radius: 12px; border: none; box-shadow: 0 3px 10px rgba(0,0,0,0.12); transition: all 0.3s ease;}
.stat-card:hover {transform: translateY(-8px); box-shadow: 0 6px 20px rgba(0,0,0,0.18);}
.stat-icon {width: 70px; height: 70px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 28px;}
.filter-card {border-radius: 12px; background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%); color: white; box-shadow: 0 3px 10px rgba(0,0,0,0.12);}
.filter-card .form-control {border-radius: 8px; border: 2px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.95);}
.filter-card label {color: white; font-weight: 600;}
.agent-card {border-radius: 10px; border: 1px solid #e3e6f0; transition: all 0.3s ease; margin-bottom: 15px;}
.agent-card:hover {box-shadow: 0 4px 12px rgba(0,0,0,0.1); transform: translateX(5px);}
.progress-bar-custom {height: 8px; border-radius: 4px; background: #e9ecef; overflow: hidden; margin-top: 5px;}
.progress-fill {height: 100%; border-radius: 4px; transition: width 0.3s ease;}
.badge-pause {background: #dc3545; color: white; padding: 8px 15px; border-radius: 20px;}
.badge-talk {background: #28a745; color: white; padding: 8px 15px; border-radius: 20px;}
.badge-wait {background: #17a2b8; color: white; padding: 8px 15px; border-radius: 20px;}
.agent-name {font-size: 18px; font-weight: 600; color: #2c3e50;}
.metric-box {background: #f8f9fa; border-radius: 8px; padding: 12px; margin: 5px 0;}
.table-wrapper {border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);}
.quick-filter {transition: all 0.3s ease; font-weight: 500;}
.quick-filter:hover {transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.2);}
.quick-filter:active, .quick-filter.active {background: #fff; transform: scale(0.95);}
.btn-group-custom .btn {flex: 1; min-width: 120px; margin-bottom: 5px;}
#customRangeBtn.active {background: rgba(255,255,255,0.9); color: #667eea; border-color: white;}
</style>
@stop

<div class="row">
<div class="col-12">
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
<h4 class="mb-sm-0 font-size-20"><i class="bx bx-pause-circle me-2"></i>Agent Pause Analytics Dashboard</h4>
<div class="page-title-right">
<ol class="breadcrumb m-0">
<li class="breadcrumb-item"><a href="javascript:void(0);">Agents</a></li>
<li class="breadcrumb-item active">Pause Analytics</li>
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
<div class="stat-icon" style="background: #5a67d8; color: white;">
<i class="bx bx-user-check"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Total Agents</p>
<h3 class="mb-0">{{ $stats['total_agents'] }}</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #48bb78; color: white;">
<i class="bx bx-phone-call"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Total Calls</p>
<h3 class="mb-0">{{ number_format($stats['total_calls']) }}</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #ed8936; color: white;">
<i class="bx bx-pause"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Total Pause Time</p>
<h3 class="mb-0">{{ gmdate('H:i:s', $stats['total_pause_time']) }}</h3>
</div>
</div>
</div>
</div>
</div>

<div class="col-xl-3 col-md-6 mb-3">
<div class="card stat-card">
<div class="card-body">
<div class="d-flex align-items-center">
<div class="stat-icon" style="background: #4299e1; color: white;">
<i class="bx bx-timer"></i>
</div>
<div class="ms-3 flex-grow-1">
<p class="text-muted mb-1 fw-medium">Avg Pause Time</p>
<h3 class="mb-0">{{ gmdate('H:i:s', $stats['avg_pause_time']) }}</h3>
</div>
</div>
</div>
</div>
</div>
</div>

<!-- Date Filter -->
<div class="row mb-4">
<div class="col-12">
<div class="card filter-card">
<div class="card-body">
<h5 class="text-white mb-3"><i class="bx bx-filter-alt me-2"></i>Quick Date Filters</h5>

<!-- Quick Filter Buttons -->
<div class="row mb-3">
<div class="col-12">
<div class="btn-group-custom d-flex flex-wrap gap-3">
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

<!-- Custom Date Range (Hidden by default) -->
<div id="customRangeSection" style="display: none;">
<hr class="border-light">
<form method="GET" action="{{ route('agentpause') }}" id="dateFilterForm" class="row g-3 align-items-end">
<div class="col-md-4">
<label for="fromdate" class="text-white"><i class="bx bx-calendar me-1"></i>From Date</label>
<input type="date" class="form-control" id="fromdate" name="fromdate" value="{{ $fromdate }}">
</div>
<div class="col-md-4">
<label for="todate" class="text-white"><i class="bx bx-calendar-check me-1"></i>To Date</label>
<input type="date" class="form-control" id="todate" name="todate" value="{{ $todate }}">
</div>
<div class="col-md-4">
<button type="submit" class="btn btn-light btn-lg px-5 me-2">
<i class="bx bx-search-alt me-1"></i>Apply
</button>
<button type="button" class="btn btn-outline-light btn-lg px-4" id="cancelCustom">
<i class="bx bx-x me-1"></i>Cancel
</button>
</div>
</form>
</div>
</div>
</div>
</div>
</div>

<!-- Agent Cards View -->
<div class="row mb-4">
@foreach($agentData as $agent)
<div class="col-lg-6 col-xl-4 mb-3">
<div class="card agent-card">
<div class="card-body">
<div class="d-flex justify-content-between align-items-start mb-3">
<div>
<h5 class="agent-name mb-1">{{ $agent['full_name'] }}</h5>
<p class="text-muted mb-0"><small><i class="bx bx-user me-1"></i>{{ $agent['user'] }}</small></p>
</div>
<span class="badge bg-primary">{{ $agent['calls'] }} calls</span>
</div>

<div class="metric-box mb-2">
<div class="d-flex justify-content-between align-items-center">
<span class="text-muted"><i class="bx bx-time me-1"></i>Login Time</span>
<strong>{{ gmdate('H:i:s', $agent['login_time']) }}</strong>
</div>
</div>

<div class="row mb-2">
<div class="col-4">
<div class="text-center">
<span class="badge-talk d-block mb-1">Talk</span>
<small class="d-block fw-bold">{{ $agent['talk_percentage'] }}%</small>
<div class="progress-bar-custom">
<div class="progress-fill" style="width: {{ $agent['talk_percentage'] }}%; background: #48bb78;"></div>
</div>
</div>
</div>
<div class="col-4">
<div class="text-center">
<span class="badge-pause d-block mb-1">Pause</span>
<small class="d-block fw-bold">{{ $agent['pause_percentage'] }}%</small>
<div class="progress-bar-custom">
<div class="progress-fill" style="width: {{ $agent['pause_percentage'] }}%; background: #ed8936;"></div>
</div>
</div>
</div>
<div class="col-4">
<div class="text-center">
<span class="badge-wait d-block mb-1">Wait</span>
<small class="d-block fw-bold">{{ $agent['wait_percentage'] }}%</small>
<div class="progress-bar-custom">
<div class="progress-fill" style="width: {{ $agent['wait_percentage'] }}%; background: #4299e1;"></div>
</div>
</div>
</div>
</div>

<div class="row text-center mt-3">
<div class="col-6">
<small class="text-muted d-block">Pause Time</small>
<strong class="text-danger">{{ gmdate('H:i:s', $agent['pause_time']) }}</strong>
</div>
<div class="col-6">
<small class="text-muted d-block">Talk Time</small>
<strong class="text-success">{{ gmdate('H:i:s', $agent['talk_time']) }}</strong>
</div>
</div>
</div>
</div>
</div>
@endforeach
</div>

<!-- Detailed Table View -->
<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">
<h5 class="card-title mb-4"><i class="bx bx-table me-2"></i>Detailed Agent Statistics</h5>
<div class="table-wrapper">
<div class="table-responsive">
<table id="agentTable" class="table table-hover align-middle mb-0">
<thead class="table-light">
<tr>
<th><i class="bx bx-user"></i> Agent Name</th>
<th><i class="bx bx-id-card"></i> User ID</th>
<th><i class="bx bx-phone"></i> Calls</th>
<th><i class="bx bx-time"></i> Login Time</th>
<th><i class="bx bx-pause"></i> Pause Time</th>
<th><i class="bx bx-phone-call"></i> Talk Time</th>
<th><i class="bx bx-timer"></i> Wait Time</th>
<th><i class="bx bx-bar-chart"></i> Pause %</th>
@foreach($breaks as $break)
<th><i class="bx bx-coffee"></i> {{ $break->sub_status }}</th>
@endforeach
</tr>
</thead>
<tbody>
@foreach($agentData as $agent)
<tr>
<td><strong>{{ $agent['full_name'] }}</strong></td>
<td><code>{{ $agent['user'] }}</code></td>
<td><span class="badge bg-primary">{{ $agent['calls'] }}</span></td>
<td>{{ gmdate('H:i:s', $agent['login_time']) }}</td>
<td><span class="text-danger fw-bold">{{ gmdate('H:i:s', $agent['pause_time']) }}</span></td>
<td><span class="text-success fw-bold">{{ gmdate('H:i:s', $agent['talk_time']) }}</span></td>
<td>{{ gmdate('H:i:s', $agent['wait_time']) }}</td>
<td>
<div class="d-flex align-items-center">
<span class="me-2">{{ $agent['pause_percentage'] }}%</span>
<div class="progress-bar-custom flex-grow-1">
<div class="progress-fill" style="width: {{ $agent['pause_percentage'] }}%; background: #f5576c;"></div>
</div>
</div>
</td>
@foreach($breaks as $break)
<td>{{ gmdate('H:i:s', isset($agent['breaks'][$break->sub_status]) ? $agent['breaks'][$break->sub_status] : 0) }}</td>
@endforeach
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

<!-- Auto-refresh indicator -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
<div class="toast show" role="alert">
<div class="toast-header bg-primary text-white">
<i class="bx bx-refresh bx-spin me-2"></i>
<strong class="me-auto">Auto-Refresh</strong>
<small id="countdown">30s</small>
</div>
<div class="toast-body">
<small>Next refresh in <span id="timer" class="fw-bold text-primary">30</span> seconds</small>
<div class="progress mt-2" style="height: 4px;">
<div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 100%"></div>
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
$('#agentTable').DataTable({
lengthChange: true,
pageLength: 25,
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
lengthMenu: "Show _MENU_ agents"
},
dom: 'Bfrtip'
}).buttons().container().appendTo('#agentTable_wrapper .col-md-6:eq(0)');

// Auto-refresh functionality
var refreshInterval = 30; // seconds
var currentTime = refreshInterval;
var refreshTimer;

function startRefreshTimer() {
currentTime = refreshInterval;
updateTimerDisplay();
refreshTimer = setInterval(function() {
currentTime--;
if (currentTime <= 0) {
clearInterval(refreshTimer);
location.reload();
return;
}
updateTimerDisplay();
}, 1000);
}

function updateTimerDisplay() {
$('#timer').text(currentTime);
$('#countdown').text(currentTime + 's');
var percentage = (currentTime / refreshInterval) * 100;
$('#progressBar').css('width', percentage + '%');
}

startRefreshTimer();

// Quick Date Filter functionality
$('.quick-filter').click(function() {
var range = $(this).data('range');
var fromDate = '';
var toDate = '';
var today = new Date();
var year = today.getFullYear();
var month = String(today.getMonth() + 1).padStart(2, '0');
var day = String(today.getDate()).padStart(2, '0');

// Calculate dates based on range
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

// Navigate to the filtered URL
window.location.href = '{{ route("agentpause") }}?fromdate=' + fromDate + '&todate=' + toDate;
});

// Custom Range Button
$('#customRangeBtn').click(function() {
$('#customRangeSection').slideDown();
$(this).addClass('active');
});

$('#cancelCustom').click(function() {
$('#customRangeSection').slideUp();
$('#customRangeBtn').removeClass('active');
});
});
</script>
@stop
