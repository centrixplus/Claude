@extends('layouts.master')
@section('title', 'Dashboard')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
/* Modern Dashboard Styles */
body {
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8ee 100%);
}

/* Date Filter Card */
.filter-card {
    border-radius: 16px;
    background: white;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
}

.filter-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    transform: translateY(-2px);
}

.filter-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    color: white;
}

.filter-header h5 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 10px;
}

.filter-body {
    padding: 25px;
}

.filter-body .form-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 8px;
    font-size: 14px;
}

.filter-body .form-control {
    border-radius: 10px;
    border: 2px solid #e2e8f0;
    padding: 10px 15px;
    transition: all 0.3s ease;
}

.filter-body .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.btn-search {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.btn-search:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
}

/* Statistics Cards */
.stat-card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    background: white;
    margin-bottom: 20px;
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.stat-card .card-body {
    padding: 25px;
    position: relative;
    z-index: 1;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--card-color-1, #667eea), var(--card-color-2, #764ba2));
}

.stat-card.total-calls {
    --card-color-1: #667eea;
    --card-color-2: #764ba2;
}

.stat-card.outbound-calls {
    --card-color-1: #4299e1;
    --card-color-2: #3182ce;
}

.stat-card.connected-calls {
    --card-color-1: #48bb78;
    --card-color-2: #38a169;
}

.stat-card.inbound-calls {
    --card-color-1: #0891b2;
    --card-color-2: #0e7490;
}

.stat-card.missed-calls {
    --card-color-1: #ed8936;
    --card-color-2: #dd6b20;
}

.stat-card.net-missed {
    --card-color-1: #f56565;
    --card-color-2: #e53e3e;
}

.stat-card.sla-within {
    --card-color-1: #10b981;
    --card-color-2: #059669;
}

.stat-card.sla-without {
    --card-color-1: #6366f1;
    --card-color-2: #4f46e5;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    margin-bottom: 15px;
    background: linear-gradient(135deg, var(--card-color-1, #667eea), var(--card-color-2, #764ba2));
    color: white;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.stat-label {
    font-size: 13px;
    color: #718096;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.stat-value {
    font-size: 28px;
    font-weight: 700;
    color: #2d3748;
    margin: 0;
}

.stat-value small {
    font-size: 24px;
}

/* Chart Cards */
.chart-card {
    border-radius: 16px;
    border: none;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    background: white;
    margin-bottom: 20px;
    overflow: hidden;
}

.chart-card .accordion-item {
    border: none;
}

.chart-card .accordion-button {
    background: white;
    color: #2d3748;
    font-weight: 600;
    font-size: 16px;
    padding: 20px 25px;
    border: none;
    border-radius: 0;
    transition: all 0.3s ease;
}

.chart-card .accordion-button:not(.collapsed) {
    background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    color: #667eea;
    box-shadow: none;
}

.chart-card .accordion-button:hover {
    background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
}

.chart-card .accordion-button::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23667eea'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
}

.chart-card .card-body {
    padding: 25px;
}

/* Table Improvements */
.table-responsive {
    border-radius: 12px;
    overflow: hidden;
}

.table {
    margin-bottom: 0;
}

.table thead th {
    background: linear-gradient(135deg, #f7fafc 0%, #edf2f7 100%);
    color: #2d3748;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border: none;
    padding: 15px 12px;
}

.table tbody td {
    padding: 12px;
    vertical-align: middle;
    border-color: #e2e8f0;
    color: #4a5568;
}

.table tbody tr {
    transition: all 0.2s ease;
}

.table tbody tr:hover {
    background-color: #f7fafc;
}

/* Badge Improvements */
.badge {
    padding: 6px 12px;
    border-radius: 6px;
    font-weight: 600;
    font-size: 12px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .stat-card .card-body {
        padding: 20px;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 24px;
    }

    .filter-body {
        padding: 20px;
    }

    .chart-card .accordion-button {
        font-size: 14px;
        padding: 15px 20px;
    }

    .chart-card .card-body {
        padding: 20px;
    }
}

@media (max-width: 576px) {
    .stat-card {
        margin-bottom: 15px;
    }

    .stat-value {
        font-size: 22px;
    }

    .filter-header {
        padding: 15px;
    }

    .filter-header h5 {
        font-size: 16px;
    }
}

/* Animation */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.stat-card, .filter-card, .chart-card {
    animation: fadeInUp 0.5s ease;
}

.stat-card:nth-child(1) { animation-delay: 0.05s; }
.stat-card:nth-child(2) { animation-delay: 0.1s; }
.stat-card:nth-child(3) { animation-delay: 0.15s; }
.stat-card:nth-child(4) { animation-delay: 0.2s; }
</style>
@stop
@section('pageBody')

<!-- Date Filter Section -->
<div class="row mb-4">
    <div class="col-xl-4 col-lg-5 col-md-6">
        <div class="card filter-card">
            <div class="filter-header">
                <h5><i class="bx bx-calendar"></i> Date Range Filter</h5>
            </div>
            <div class="filter-body">
                <div class="mb-3">
                    <label class="form-label">From Date</label>
                    <input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
                </div>
                <div class="mb-3">
                    <label class="form-label">To Date</label>
                    <input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
                </div>
                <div class="text-center">
                    <button type="button" class="btn btn-search w-100" id="submitbtn">
                        <i class="bx bx-search-alt me-2"></i>Search
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="col-xl-8 col-lg-7 col-md-6">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card total-calls">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-phone"></i>
                        </div>
                        <p class="stat-label">Total Calls</p>
                        <h5 class="stat-value">{{$inbound+$outbound}}</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card outbound-calls">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-phone-outgoing"></i>
                        </div>
                        <p class="stat-label">Outbound</p>
                        <h5 class="stat-value text-primary">{{$outbound}}</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card connected-calls">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-check-circle"></i>
                        </div>
                        <p class="stat-label">Connected</p>
                        <h5 class="stat-value text-success">{{$outbound_connected}}</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card inbound-calls">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-phone-incoming"></i>
                        </div>
                        <p class="stat-label">Inbound</p>
                        <h5 class="stat-value text-info">{{$inbound}}</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card missed-calls">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-phone-off"></i>
                        </div>
                        <p class="stat-label">Missed Calls</p>
                        <h5 class="stat-value text-warning">{{$missed}}</h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card net-missed">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-error-circle"></i>
                        </div>
                        <p class="stat-label">Net Missed</p>
                        <h5 class="stat-value text-danger net_missed"><small>...</small></h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card sla-within">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-timer"></i>
                        </div>
                        <p class="stat-label">Within SLA</p>
                        <h5 class="stat-value text-success"><small>{{$slapercentage}}%</small></h5>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="card stat-card sla-without">
                    <div class="card-body">
                        <div class="stat-icon">
                            <i class="bx bx-time-five"></i>
                        </div>
                        <p class="stat-label">Without SLA</p>
                        <h5 class="stat-value text-info"><small>{{$notslapercentage}}%</small></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row">
    <div class="col-lg-12">
        <div class="card chart-card">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headinginbout">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseinbout" aria-expanded="true" aria-controls="flush-collapseinbout">
                        <i class="bx bx-bar-chart-alt-2 me-2"></i> Incoming / Outgoing Calls by Hourly
                    </button>
                </h2>
                <div id="flush-collapseinbout" class="accordion-collapse collapse show" aria-labelledby="flush-headinginbout">
                    <div class="card-body">
                        <div id="allcalls"></div>
                        <div class="dropdown-divider my-4"></div>
                        <div id="allcalls2"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Agents by Projects -->
<div class="row">
    <div class="col-lg-12">
        <div class="card chart-card">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingagentsch">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseagentsch" aria-expanded="true" aria-controls="flush-collapseagentsch">
                        <i class="bx bx-group me-2"></i> Live Agents by Projects
                    </button>
                </h2>
                <div id="flush-collapseagentsch" class="accordion-collapse collapse show" aria-labelledby="flush-headingagentsch">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>UserID</th>
                                        <th>Status</th>
                                        <th>Projects</th>
                                        <th>Campaign</th>
                                    </tr>
                                </thead>
                                <tbody class="liveprojects">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Live Agents and Scheduled Agents -->
<div class="row">
    <div class="col-lg-7">
        <div class="card chart-card">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingagent">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseagent" aria-expanded="true" aria-controls="flush-collapseagent">
                        <i class="bx bx-user-voice me-2"></i> Live Agents On Calls
                    </button>
                </h2>
                <div id="flush-collapseagent" class="accordion-collapse collapse show" aria-labelledby="flush-headingagent">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Station</th>
                                        <th>UserID</th>
                                        <th>SessionID</th>
                                        <th>Status</th>
                                        <th>Campaign</th>
                                    </tr>
                                </thead>
                                <tbody class="live_agentstable">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card chart-card">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingagentsch2">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseagentsch2" aria-expanded="true" aria-controls="flush-collapseagentsch2">
                        <i class="bx bx-calendar-check me-2"></i> Scheduled Agents
                    </button>
                </h2>
                <div id="flush-collapseagentsch2" class="accordion-collapse collapse show" aria-labelledby="flush-headingagentsch2">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Agent Name</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($agent_schedulelists as $agent)
                                    <tr>
                                        <td>{{$agent->agent_name}}</td>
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

<!-- Agent Calls Summary -->
<div class="row">
    <div class="col-lg-12">
        <div class="card chart-card">
            <div class="accordion-item">
                <h2 class="accordion-header" id="flush-headingagentcall">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseagentcall" aria-expanded="true" aria-controls="flush-collapseagentcall">
                        <i class="bx bx-stats me-2"></i> Agent Calls Summary
                    </button>
                </h2>
                <div id="flush-collapseagentcall" class="accordion-collapse collapse show" aria-labelledby="flush-headingagentcall">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table align-middle table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Agent Name</th>
                                        <th>Calls</th>
                                        <th>Inbounds</th>
                                        <th>Outbounds</th>
                                        <th>Outbound Connected</th>
                                        <th>In Percentage</th>
                                        <th>Service Level</th>
                                        <th>Occupancy Time</th>
                                    </tr>
                                </thead>
                                <tbody class="top_agentstable">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- List Charts -->
<div class="row">
@foreach ($list_idss as $lids)
    <div class="col-lg-6" id="listchartdiv{{$lids->id}}">
        <div class="card chart-card">
            <div class="card-body">
                <h4 class="card-title mb-4">
                    <i class="bx bx-list-ul me-2"></i>
                    <span class="listname_{{$lids->id}}"></span>
                </h4>
                <div id="listchart{{$lids->id}}"></div>
            </div>
        </div>
    </div>
@endforeach
</div>

<!-- Hidden IN-GROUPS STATS -->
<div class="row" style="display: none;">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-2 text-center">IN-GROUPS STATS</h4>
                <div class="table-responsive">
                    <table class="table align-middle table-nowrap mb-0">
                        <tbody class="ingroup_stats">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div id="exampleModalFullscreen" class="modal fade ExportModal" tabindex="-1" aria-labelledby="#ExportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header pb-1">
                <h4 class="modal-title text-secondary" id="ExportModalLabel"></h4>
                <button type="button" class="btn btn-danger waves-effect" id="exportclose" data-bs-dismiss="modal">Close</button>
            </div>
            <div class="modal-body p-0">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100">
                                    <thead id="export_table_head"></thead>
                                    <tbody id="export_table"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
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
<script src="{{asset('/assets')}}/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>

<script src="{{asset('/assets')}}/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script src="{{asset('/assets')}}/apexcharts/dist/apexcharts.js"></script>
<script type="text/javascript">
$('#submitbtn').click(function() {
    var fdate = $("#fromdate").val();
    var todate = $("#todate").val();
    var submiturl = "{{url('/dashboard')}}/"+fdate+"/"+todate;
    window.location.href = submiturl;
});

getliveprojects();
function getliveprojects() {
var exportloutboundurl = "{{url('/getliveproject')}}/0";
$.getJSON(exportloutboundurl, function(data) {
    $(".liveprojects").html(data.html);
});
}

$(document).ready(function() {
  $(".page-loader-wrapper").hide();
  $('#v-pills-1').click();
  var jsonurl = "{{url('/getnetmissed')}}/{{$fromdate}}/{{$todate1}}";
  var agenturl = "{{url('/gettopagents')}}/{{$fromdate}}/{{$todate1}}";
  var outboundurl = "{{url('/getoutboundsummary')}}/{{$fromdate}}/{{$todate1}}";
  var liveagenturl = "{{url('/getlivaeagents')}}";
  var ingroupurl = "{{url('/getingroupstats')}}/{{$fromdate}}/{{$todate1}}";

  $.getJSON(agenturl, function(data) {
      $(".top_agentstable").html(data.agenthtml);
  });
  $.getJSON(liveagenturl, function(data) {
      console.log(data.queuehtml);
      $(".live_agentstable").html(data.queuehtml);
  });
  $.getJSON(ingroupurl, function(data) {
      $(".ingroup_stats").html(data.ingrouphtml);
  });
  $.getJSON(jsonurl, function(data) {
      console.log(data.count);
      $(".net_missed").html(data.count);
  });
});
</script>
<script>
<?php
  $hrmcalls = '';
  $hricalls = '';
  $hrocalls = '';
  $hroccalls = '';
  $hrs = '';
  $mstatus = 'DROP,NANQUE';
  for ($time=7; $time <= 22 ; $time++) {
      $time1 = $time+1;
      $time1 = sprintf("%02d", $time);

      $icalls = App\VicidialCloserLog::select("status","call_date")->whereBetween('call_date',[$fromdate, $todate1])->where(DB::raw("(DATE_FORMAT(call_date,'%H'))"),$time1)->count();
      $mcalls = App\VicidialCloserLog::whereBetween('call_date',[$fromdate, $todate1])->whereIn('status',explode(",", $mstatus))->where(DB::raw("(DATE_FORMAT(call_date,'%H'))"),$time1)->count();
      $ocalls = App\VicidialLog::select("status","call_date")->whereBetween('call_date',[$fromdate, $todate1])->where(DB::raw("(DATE_FORMAT(call_date,'%H'))"),$time1)->count();
      $occalls = App\VicidialLog::select("status","call_date")->whereBetween('call_date',[$fromdate, $todate1])->where('length_in_sec','>','0')->where('status','!=','Drop')->where(DB::raw("(DATE_FORMAT(call_date,'%H'))"),$time1)->count();

      $hrs .= '"'.$time1.'",';
      $hricalls .= $icalls.",";
      $hrmcalls .= $mcalls.",";
      $hrocalls .= $ocalls.",";
      $hroccalls .= $occalls.",";

  }
?>
var options = {
          series: [
          {
            name: "Incoming Calls ",
            data: [<?php echo rtrim($hricalls, ", "); ?>]
          },
          {
            name: "Missed Calls",
            data: [<?php echo rtrim($hrmcalls, ", "); ?>]
          }
        ],
          chart: {
          height: 350,
          type: 'line',
          dropShadow: {
            enabled: true,
            color: '#000',
            top: 18,
            left: 7,
            blur: 10,
            opacity: 0.2
          },
          toolbar: {
            show: false
          }
        },
        colors: ["#77B6EA","#ed7d31","#545454","#70ad46"],
        dataLabels: {
          enabled: true,
        },
        stroke: {
          curve: 'smooth'
        },
        title: {
          text: 'Incoming Calls Per Hour',
          align: 'left'
        },
        grid: {
          borderColor: '#e7e7e7',
          row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5
          },
        },
        markers: {
          size: 1
        },
        xaxis: {
          categories: ["7AM","8AM","9AM","10AM","11AM","12PM","1PM","2PM","3PM","4PM","5PM","6PM","7PM","8PM","9PM","10PM"],
          title: {
            text: 'Hours'
          }
        },
        yaxis: {
          title: {
            text: 'Calls'
          }
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          floating: true,
          offsetY: -25,
          offsetX: -5
        }
        };

var chart = new ApexCharts(document.querySelector("#allcalls2"), options);
chart.render();
var options = {
          series: [
          {
            name: "Outgoing Calls ",
            data: [<?php echo rtrim($hrocalls, ", "); ?>]
          },
          {
            name: "Outgoing Connected Calls ",
            data: [<?php echo rtrim($hroccalls, ", "); ?>]
          }
        ],
          chart: {
          height: 350,
          type: 'line',
          dropShadow: {
            enabled: true,
            color: '#000',
            top: 18,
            left: 7,
            blur: 10,
            opacity: 0.2
          },
          toolbar: {
            show: false
          }
        },
        colors: ["#545454","#70ad46"],
        dataLabels: {
          enabled: true,
        },
        stroke: {
          curve: 'smooth'
        },
        title: {
          text: 'Outgoing Calls Per Hour',
          align: 'left'
        },
        grid: {
          borderColor: '#e7e7e7',
          row: {
            colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.5
          },
        },
        markers: {
          size: 1
        },
        xaxis: {
          categories: ["7AM","8AM","9AM","10AM","11AM","12PM","1PM","2PM","3PM","4PM","5PM","6PM","7PM","8PM","9PM","10PM"],
          title: {
            text: 'Hours'
          }
        },
        yaxis: {
          title: {
            text: 'Calls'
          }
        },
        legend: {
          position: 'top',
          horizontalAlign: 'right',
          floating: true,
          offsetY: -25,
          offsetX: -5
        }
        };

var chart = new ApexCharts(document.querySelector("#allcalls"), options);
chart.render();
</script>
<script>
<?php
foreach ($list_idss as $lids) {
$chartid = $lids->id;
?>
var listurl = "{{url('/getlistdetails')}}/{{$chartid}}/{{$fromdate}}/{{$todate1}}";

$.getJSON(listurl, function(data) {
console.log(data);
var totallist =  data.total;
var list_name = data.listname;
$(".listname_<?php echo $chartid; ?>").html(list_name);

var options = {
          series: [{
          name: 'Total',
          data: [data.total]
        },{
          name: 'Outbounds',
          data: [data.outbound]
        }, {
          name: 'Connected',
          data: [data.outbound_connected]
        }, {
          name: 'Inbound',
          data: [data.inbound]
        }, {
          name: 'Missed',
          data: [data.missedcall]
        }, {
          name: 'Netmissed',
          data: [data.netmissed]
        }],
          chart: {
          type: 'bar',
          height: 430
        },
        plotOptions: {
          bar: {
            horizontal: false,
            dataLabels: {
              position: 'top',
            },
          }
        },
        colors: ["#4473c5","#ed7d31","#70ad46","#a5a5a5","#ffc000","#ef5734","#fd5558"],
        dataLabels: {
          enabled: true,
          offsetX: 0,
          style: {
            fontSize: '12px',
            colors: ['#fff']
          }
        },
        stroke: {
          show: true,
          width: 2,
          colors: ['#fff']
        },
        xaxis: {
          categories: [list_name],
        },
        fill: {
          opacity: 1
        },
        legend: {
          position: 'right',
          offsetX: 0,
          offsetY: 50
        },
        };

        var chart = new ApexCharts(document.querySelector("#listchart<?php echo $chartid; ?>"), options);
        chart.render();
    });

<?php  }  ?>
</script>
<script type="text/javascript">
  function getexportlists(listid) {

    $(".page-loader-wrapper").show();
    var exportlisturl = "{{url('/exportlists')}}/"+listid+"/{{$fromdate}}/{{$todate1}}";
    $.getJSON(exportlisturl, function(data) {
        console.log(data.listhtml);
        $("#ExportModalLabel").html('List Details');
        $('.ExportModal').modal('show');
        $("#export_table_head").html(data.listheadhtml);
        $("#export_table").html(data.listhtml);
        exporttable('List Details');
    });
}

function getexportoutbounds() {

    $(".page-loader-wrapper").show();
    var status = $("#outboundstatus").val();
    if(status == ''){  alert("Choose any Option"); return false;}
    var exportoutboundurl = "{{url('/exportoutbounds')}}/"+status+"/{{$fromdate}}/{{$todate1}}";
    $.getJSON(exportoutboundurl, function(data) {
        console.log(data.listhtml);
        $("#ExportModalLabel").html('Outbound Details');
        $('.ExportModal').modal('show');
        $("#export_table_head").html(data.listheadhtml);
        $("#export_table").html(data.listhtml);
        exporttable('Outbound Details');
    });
}

function getliveproject(key) {
    var exportloutboundurl = "{{url('/getliveproject')}}/"+key;
    $.getJSON(exportloutboundurl, function(data) {
        console.log(data.html);
        $("#vdiv-"+data.key).html(data.html);
    });
}

function getexportenquiries() {

    $(".page-loader-wrapper").show();
    var idval = $("#enquiryid").val();
    if(idval == ''){  alert("Choose any Option"); return false;}
    var exportenquiryurl = "{{url('/exportenquiries')}}/"+idval+"/{{$fromdate}}/{{$todate1}}";
    $.getJSON(exportenquiryurl, function(data) {
        $("#ExportModalLabel").html('Enquiry Details');
        $('.ExportModal').modal('show');
        $("#export_table_head").html(data.listheadhtml);
        $("#export_table").html(data.listhtml);
        exporttable('Enquiry Details');
    });
}


function exporttable(titlename) {
  $("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")
}

$('#exportclose').click(function() {
    location.reload();
});
</script>
@stop
