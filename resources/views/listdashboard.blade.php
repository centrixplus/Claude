@extends('layouts.master')
@section('title', 'Dashboard')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<!-- start page title -->
<div class="row">
<div class="col-xl-12">
<div class="card overflow-hidden">
<div class="card-body pt-0">
    <div class="row"> 
        <div class="col-sm-12">
            <div class="pt-4">
                <div class="row">
                  <div class="col-md-2 mb-3 me-3">
                      <label class="form-label">From :</label>
                      <input class="form-control" type="date" value="{{$fromdate}}" name="fromdate" id="fromdate">
                  </div>
                  <div class="col-md-2 mb-3 me-3">
                      <label class="form-label">To :</label>
                      <input class="form-control" type="date" value="{{$todate}}" name="todate" id="todate">
                  </div>
                  <div class="col-lg-3">
                      <div>
                          <label>List ID</label>
                          <select class="form-control" name="listid" id="listid">
                              {!!App\VicidialLists::Options($listid)!!}
                          </select>
                      </div>
                  </div>
                  <div class="col-lg-2">
                      <div>
                          <label>Date By</label>
                          <select class="form-control" name="datetype" id="datetype">
                              <option @if($datetype == '1') selected @endif value="1">Modify Date</option>
                              <option @if($datetype == '2') selected @endif value="2">Entry Date</option>
                          </select>
                      </div>
                  </div>
                  <div class="col-md-2 mb-3">
                    <button type="button" class="btn mt-3 btn-primary waves-effect waves-light" id="submitbtn">Search <i class="mdi mdi-arrow-right ms-1"></i></button>
                  </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>

@if($list_ids)
<div class="row">
<div class="card">
  <div class="card-body">
      <div class="text-center mb-4">
          <h3>{{$list_ids->list_name}}</h3>
      </div>

        <?php 
        $dial_lists_newper = App\Average::MathPER($dial_lists_new,$dial_lists_total);
        $dial_lists_ansper = App\Average::MathPER($dial_lists_ans,$dial_lists_total);
        $dial_lists_bper = App\Average::MathPER($dial_lists_b,$dial_lists_total);
        $dial_lists_naper = App\Average::MathPER($dial_lists_na,$dial_lists_total);
        $dial_lists_bper = App\Average::MathPER($dial_lists_b,$dial_lists_total);
        $dial_lists_dropper = App\Average::MathPER($dial_lists_drop,$dial_lists_total);

        $dial_lists_newper1 = App\Average::MathPER($dial_lists_new1,$dial_lists_total1);
        $dial_lists_ansper1 = App\Average::MathPER($dial_lists_ans1,$dial_lists_total1);
        $dial_lists_bper1 = App\Average::MathPER($dial_lists_b1,$dial_lists_total1);
        $dial_lists_naper1 = App\Average::MathPER($dial_lists_na1,$dial_lists_total1);
        $dial_lists_bper1 = App\Average::MathPER($dial_lists_b1,$dial_lists_total1);
        $dial_lists_dropper1 = App\Average::MathPER($dial_lists_drop1,$dial_lists_total1);
        ?>
    <div class="row">
    <div class="col-xl-5 p-2">
      <h4 class="card-title mb-4 text-muted">Reports By Search</h4>
      <div class="table-responsive mt-4">
          <table class="table align-middle table-nowrap">
              <tbody>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Total Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_total1}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-dark rounded" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Dialable Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_new1}}</h5></td>
                      <td><div class="progress bg-trnewparent progress-sm"><div class="progress-bar bg-primary rounded" role="progressbar" style="width: {{$dial_lists_newper1}}%" aria-valuenow="{{$dial_lists_newper1}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Answered Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_ans1}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-success rounded" role="progressbar" style="width: {{$dial_lists_ansper1}}%" aria-valuenow="{{$dial_lists_ansper1}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Rejected Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_b1}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-secondary rounded" role="progressbar" style="width: {{$dial_lists_bper1}}%" aria-valuenow="{{$dial_lists_bper1}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">No Answer Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_na1}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-danger rounded" role="progressbar" style="width: {{$dial_lists_naper1}}%" aria-valuenow="{{$dial_lists_naper1}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Dropped Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_drop1}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-warning rounded" role="progressbar" style="width: {{$dial_lists_dropper1}}%" aria-valuenow="{{$dial_lists_dropper1}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
              </tbody>
          </table>
      </div>
    </div>
    <div class="col-xl-7 p-2">
      <h4 class="card-title mb-4 text-muted">Reports By Search<a href="javascript: void(0);" class="btn btn-primary waves-effect waves-light btn-sm float-end" onclick="getexportlists('{{$list_ids->list_id}}');">Export</a></h4>
      <div class="table-responsive mt-4">
        <div id="listchart"></div>
      </div>
    </div>
    <div class="col-xl-12 p-2">
      <h4 class="card-title mb-4 text-muted">Overall Report</h4>
      <div class="table-responsive mt-4">
          <table class="table align-middle table-nowrap">
              <tbody>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Total Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_total}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-dark rounded" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Dialable Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_new}}</h5></td>
                      <td><div class="progress bg-trnewparent progress-sm"><div class="progress-bar bg-primary rounded" role="progressbar" style="width: {{$dial_lists_newper}}%" aria-valuenow="{{$dial_lists_newper}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Answered Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_ans}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-success rounded" role="progressbar" style="width: {{$dial_lists_ansper}}%" aria-valuenow="{{$dial_lists_ansper}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Rejected Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_b}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-secondary rounded" role="progressbar" style="width: {{$dial_lists_bper}}%" aria-valuenow="{{$dial_lists_bper}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">No Answer Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_na}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-danger rounded" role="progressbar" style="width: {{$dial_lists_naper}}%" aria-valuenow="{{$dial_lists_naper}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
                  <tr>
                      <td style="width: 30%"><p class="mb-0">Dropped Calls</p></td>
                      <td style="width: 25%"><h5 class="mb-0">{{$dial_lists_drop}}</h5></td>
                      <td><div class="progress bg-transparent progress-sm"><div class="progress-bar bg-warning rounded" role="progressbar" style="width: {{$dial_lists_dropper}}%" aria-valuenow="{{$dial_lists_dropper}}" aria-valuemin="0" aria-valuemax="100"></div></div></td>
                  </tr>
              </tbody>
          </table>
      </div>
    </div>
    </div>
  </div>
</div>
</div>
@endif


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
        </div> <!-- end col -->
      </div> <!-- end row -->
    </div>
</div><!-- /.modal-content -->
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
    var listid = $("#listid").val();
    var datetype = $("#datetype").val();
    var submiturl = "{{url('/list/dashboard')}}/"+fdate+"/"+todate+"/"+listid+"/"+datetype;
    window.location.href = submiturl;
});
</script> 
<script type="text/javascript">
function getexportlists(listid) {
  $(".page-loader-wrapper").show();
    $(".page-loader-wrapper").show();
    var exportlisturl = "{{url('/exportlists')}}/"+listid+"/{{$fromdate}}/{{$todate1}}/{{$datetype}}";
    $.getJSON(exportlisturl, function(data) {
    $(".page-loader-wrapper").hide();
        //console.log(data.listhtml);
        $("#ExportModalLabel").html('List Details');
        $('.ExportModal').modal('show'); 
        $("#export_table_head").html(data.listheadhtml);
        $("#export_table").html(data.listhtml);
        exporttable('List Details');
    });
}

function exporttable(titlename) {
  $("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")
}
$('#exportclose').click(function() {
    location.reload();
});
</script>    
<script>
<?php if($list_ids){ ?>
var listurl = "{{url('/getlistdetails')}}/{{$listid}}/{{$fromdate}}/{{$todate1}}";
$.getJSON(listurl, function(data) {
console.log(data);
var totallist =  "{{$list_ids}}";
var list_name = "{{$list_ids->list_name}}";
var options = {
          series: [{
          name: 'Total',
          data: [<?php echo $dial_lists_total1; ?>]
        },{
          name: 'Dialable',
          data: [<?php echo $dial_lists_new1; ?>]
        }, {
          name: 'Answer',
          data: [<?php echo $dial_lists_ans1; ?>]
        }, {
          name: 'No Answer',
          data: [<?php echo $dial_lists_na1; ?>]
        }, {
          name: 'Rejected',
          data: [<?php echo $dial_lists_b1; ?>]
        }, {
          name: 'Drop',
          data: [<?php echo $dial_lists_drop1; ?>]
        }],
          chart: {
          type: 'bar',
          height: 280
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

        var chart = new ApexCharts(document.querySelector("#listchart"), options);
        chart.render();
});
<?php } ?>
</script>       
@stop





