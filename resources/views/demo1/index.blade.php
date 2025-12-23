@extends('layouts.master')
@section('title', 'Demo1 - Call Logs Dashboard')
@section('pageBody')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
.stat-card {border-radius: 10px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;}
.stat-card:hover {transform: translateY(-5px); box-shadow: 0 4px 15px rgba(0,0,0,0.15);}
.stat-icon {width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px;}
.search-card {border-radius: 10px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;}
.search-card .form-label {color: white; font-weight: 500;}
.search-card .form-control {border-radius: 8px; border: 2px solid rgba(255,255,255,0.3); background: rgba(255,255,255,0.9);}
.table-card {border-radius: 10px; border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1);}
.duration-bar {height: 6px; background: #e9ecef; border-radius: 3px; overflow: hidden;}
.duration-fill {height: 100%; background: linear-gradient(90deg, #667eea 0%, #764ba2 100%); border-radius: 3px;}
</style>
@stop
<div class="row">
<div class="col-12">
<div class="page-title-box d-sm-flex align-items-center justify-content-between">
<h4 class="mb-sm-0 font-size-18"><i class="bx bx-phone-call me-2"></i>Call Logs Dashboard</h4>
<div class="page-title-right"><ol class="breadcrumb m-0"><li class="breadcrumb-item"><a href="javascript: void(0);">Demo1</a></li><li class="breadcrumb-item active">Call Logs</li></ol></div>
</div></div></div>
<div class="row mb-4">
<div class="col-xl-3 col-md-6">
<div class="card stat-card"><div class="card-body"><div class="d-flex align-items-center">
<div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;"><i class="bx bx-phone-call"></i></div>
<div class="ms-3 flex-grow-1"><p class="text-muted mb-1">Total Calls</p><h4 class="mb-0">{{ $stats['total_calls'] }}</h4></div>
</div></div></div></div>
<div class="col-xl-3 col-md-6">
<div class="card stat-card"><div class="card-body"><div class="d-flex align-items-center">
<div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;"><i class="bx bx-time-five"></i></div>
<div class="ms-3 flex-grow-1"><p class="text-muted mb-1">Total Duration</p><h4 class="mb-0">{{ gmdate('H:i:s', $stats['total_duration']) }}</h4></div>
</div></div></div></div>
<div class="col-xl-3 col-md-6">
<div class="card stat-card"><div class="card-body"><div class="d-flex align-items-center">
<div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;"><i class="bx bx-bar-chart-alt"></i></div>
<div class="ms-3 flex-grow-1"><p class="text-muted mb-1">Avg Duration</p><h4 class="mb-0">{{ $stats['avg_duration'] }}s</h4></div>
</div></div></div></div>
<div class="col-xl-3 col-md-6">
<div class="card stat-card"><div class="card-body"><div class="d-flex align-items-center">
<div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); color: white;"><i class="bx bx-trending-up"></i></div>
<div class="ms-3 flex-grow-1"><p class="text-muted mb-1">Longest Call</p><h4 class="mb-0">{{ gmdate('i:s', $stats['longest_call']) }}</h4></div>
</div></div></div></div>
</div>
<div class="row mb-4"><div class="col-12">
<div class="card search-card"><div class="card-body">
<div class="d-flex align-items-center mb-3"><i class="bx bx-search-alt font-size-24 me-2"></i><h5 class="card-title mb-0" style="color: white;">Search & Filter Calls</h5></div>
<form method="GET" action="{{ route('demo1') }}" class="row g-3">
<div class="col-md-4"><label for="date" class="form-label"><i class="bx bx-calendar me-1"></i>Search by Date</label><input type="date" class="form-control" id="date" name="date" value="{{ request('date') }}"></div>
<div class="col-md-4"><label for="month" class="form-label"><i class="bx bx-calendar-alt me-1"></i>Search by Month</label><input type="month" class="form-control" id="month" name="month" value="{{ request('month') }}"></div>
<div class="col-md-4 d-flex align-items-end">
<button type="submit" class="btn btn-light me-2 px-4"><i class="bx bx-search-alt me-1"></i>Search</button>
<a href="{{ route('demo1') }}" class="btn btn-outline-light px-4"><i class="bx bx-refresh me-1"></i>Clear</a>
</div>
</form>
</div></div></div></div>
<div class="row"><div class="col-12">
<div class="card table-card"><div class="card-body">
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
<h5 class="card-title mb-0"><i class="bx bx-list-ul me-2"></i>Recent Call Logs <span class="badge bg-primary ms-2">{{ $stats['total_calls'] }} Calls</span></h5>
</div>
<div class="table-responsive">
<table id="datatable-calls" class="table table-hover align-middle">
<thead class="table-light"><tr>
<th><i class="bx bx-hash"></i> ID</th><th><i class="bx bx-phone"></i> Channel</th><th><i class="bx bx-category"></i> Type</th><th><i class="bx bx-user"></i> Extension</th>
<th><i class="bx bx-phone-outgoing"></i> Number Dialed</th><th><i class="bx bx-user-circle"></i> Caller Code</th><th><i class="bx bx-time"></i> Start Time</th>
<th><i class="bx bx-time-five"></i> End Time</th><th><i class="bx bx-timer"></i> Duration</th>
</tr></thead>
<tbody>
@if(isset($calls) && count($calls) > 0)
@foreach ($calls as $call)
<tr>
<td><code class="text-primary">{{$call->uniqueid}}</code></td>
<td><span class="badge badge-soft-info">{{$call->channel}}</span></td>
<td>
@if($call->type == 'SIP')
<span class="badge bg-success"><i class="bx bx-phone"></i> SIP</span>
@elseif($call->type == 'IAX2')
<span class="badge bg-primary"><i class="bx bx-broadcast"></i> IAX2</span>
@else
<span class="badge bg-secondary">{{$call->type}}</span>
@endif
</td>
<td><strong>{{$call->extension}}</strong></td>
<td><i class="bx bx-phone-outgoing text-success me-1"></i>{{$call->number_dialed}}</td>
<td>{{$call->caller_code}}</td>
<td><small class="text-muted">{{$call->start_time}}</small></td>
<td><small class="text-muted">{{$call->end_time}}</small></td>
<td>
<div><strong>{{$call->length_in_sec}}s</strong> <small class="text-muted">({{ number_format($call->length_in_min, 2) }}m)</small></div>
@php
$maxDuration = $stats['longest_call'] > 0 ? $stats['longest_call'] : 1;
$percentage = ($call->length_in_sec / $maxDuration) * 100;
@endphp
<div class="duration-bar mt-1"><div class="duration-fill" style="width: {{ $percentage }}%"></div></div>
</td>
</tr>
@endforeach
@else
<tr><td colspan="9" class="text-center py-4"><i class="bx bx-info-circle font-size-24 text-muted"></i><p class="text-muted mt-2">No call logs found</p></td></tr>
@endif
</tbody>
</table>
</div></div></div></div></div>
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
$(document).ready(function(){
var table = $("#datatable-calls").DataTable({
lengthChange: true, pageLength: 50,
buttons: [
{extend: 'excel', text: '<i class="bx bx-spreadsheet"></i> Excel', className: 'btn btn-success btn-sm'},
{extend: 'pdf', text: '<i class="bx bxs-file-pdf"></i> PDF', className: 'btn btn-danger btn-sm'},
{extend: 'print', text: '<i class="bx bx-printer"></i> Print', className: 'btn btn-info btn-sm'}
],
order: [[6, 'desc']],
language: {
search: "<i class='bx bx-search'></i> Search:",
lengthMenu: "Show _MENU_ entries",
info: "Showing _START_ to _END_ of _TOTAL_ calls",
infoEmpty: "No calls available",
infoFiltered: "(filtered from _MAX_ total calls)",
paginate: {first: "<i class='bx bx-chevrons-left'></i>", last: "<i class='bx bx-chevrons-right'></i>", next: "<i class='bx bx-chevron-right'></i>", previous: "<i class='bx bx-chevron-left'></i>"}
}
});
table.buttons().container().appendTo("#datatable-calls_wrapper .col-md-6:eq(0)");
$(".dataTables_length select").addClass("form-select form-select-sm");
});
</script>
@stop
