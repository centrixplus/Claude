@extends('layouts.master')
@section('title', 'Evaluations')
@section('StylePage')
<link href="{{asset('/assets')}}/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="{{asset('/assets')}}/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
@stop
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="card">
        <div class="card-body">
            <table id="datatable-buttons" class="table table-bordered dt-responsive nowrap w-100"> 
                <thead>
                    <th>#</th>
                    <th>Evaluation Sheet</th>
                    <th>{{ucfirst($evaluation->call_type)}}</th>
                </thead>        
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Evaluator Name</td>
                        <td>{{$evaluation->evaluator}}</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Agent Name</td>
                        <td>{{ucfirst($evaluation->agent)}}</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>File Reference Number</td>
                        <td>{{$evaluation->mobile}}</td>
                    </tr>
                    <tr class="bg-soft bg-primary">  <td>4</td><td></td><td>Score (1-3) / Comments</td> </tr>
                    <tr>
                        <td>5</td>
                        <td>Opening</td>
                        <td>{{$evaluation->open_score}} %</td>
                    </tr>
                    <tr>
                        <td>16</td>
                        <td>Knowledge</td>
                        <td>{{$evaluation->knw_score}} %</td>
                    </tr>
                    <tr>
                        <td>21</td>
                        <td>Closing</td>
                        <td>{{$evaluation->close_score}} %</td>
                    </tr>
                    @foreach($types as $type)
                    <?php $desc = 'field'.$type->id.'d'; $opt = 'field'.$type->id; ?>
                    @if($type->id <= 10)
                    <tr>
                        <td>{{$type->id+5}}</td>
                        <td>@if($evaluation->call_type == 'outbound') {{$type->name}} @else {{$type->name2}} @endif</td>
                        <td>{{$evaluation->$opt}} <small>{{$evaluation->$desc}}</small></td>
                    </tr>
                    @endif
                    @if($type->id > 10 && $type->id <= 14)
                    <tr>
                        <td>{{$type->id+6}}</td>
                        <td>@if($evaluation->call_type == 'outbound') {{$type->name}} @else {{$type->name2}} @endif</td>
                        <td>{{$evaluation->$opt}} <small>{{$evaluation->$desc}}</small></td>
                    </tr>
                    @endif
                    @if($type->id > 14 && $type->id <= 16)
                    <tr>
                        <td>{{$type->id+7}}</td>
                        <td>@if($evaluation->call_type == 'outbound') {{$type->name}} @else {{$type->name2}} @endif</td>
                        <td>{{$evaluation->$opt}} <small>{{$evaluation->$desc}}</small></td>
                    </tr>
                    @endif
                    @endforeach
                    <?php $overscore = 0; 
                    for($ii=1; $ii<=16; $ii++){ $fname = 'field'.$ii; $overscore += $evaluation->$fname; } ?>
                    <tr>
                        <td>24</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>25</td>
                        <td>OverAll Score</td>
                        <td>{{$overscore}} / {{16*3}}</td>
                    </tr>
                    <tr>
                        <td>26</td>
                        <td>OverAll Score (%)</td>
                        <td>{{$evaluation->overall_score}} %</td>
                    </tr>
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
<script>
$(document).ready(function(){$("#datatable").DataTable(),$("#datatable-buttons").DataTable({lengthChange:!1,buttons:["copy","excel","pdf"]}).buttons().container().appendTo("#datatable-buttons_wrapper .col-md-6:eq(0)"),$(".dataTables_length select").addClass("form-select form-select-sm")});
//$('#datatable-buttons').dataTable( { "ordering": false });
</script>
@stop