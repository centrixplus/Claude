@extends('layouts.master')
@section('title', 'Upload By Table')
@section('pageBody')

<section class="content">
    <div class="container-fluid pt-3">
        <!-- Input -->
        <div class="row clearfix">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="card">
                <div class="pt-3 pl-3 pr-3 pb-3">
                @if(session('alert'))
                    <div class="alert alert-success">{!! session('alert') !!}.</div>
                @endif
                <form  action="{{url('/autoupload_api/store')}}" method="post">
                    {{csrf_field()}}  
                <div class="row clearfix">                   
                    <div class="col-sm-3">
                    <label>Agent ID</label>
                    <select class="form-control show-tick" name="agentid" id="agentid" onChange="agentrecords(this.value);">
                        {!!App\Test::Options('All')!!}
                    </select>
                    </div>                  
                    <div class="col-sm-3">
                    <label>List ID</label>
                    <select class="form-control show-tick" name="listid" id="listid">
                        {!!App\VicidialLists::Options('All')!!}
                        <!-- <option value="1002"> TEST</option> -->
                    </select>
                    </div>                  
                    <div class="col-sm-2">
                    <label>Total Records</label><br>
                    <h4 class="agentcount"></h4>
                    </div>                    
                    <div class="col-sm-2">
                        <input type="text" class="knob dial3" value="0" data-width="60" data-height="60" data-thickness="0.2" data-fgColor="#8fbc8f" readonly>
                    </div>     
                <div class="col-sm-2" id="submitbtn"><br>
                <button type="submit" class="btn btn-raised btn-primary m-t-15 waves-effect">Upload</button>
                </div>
                <input type="hidden" name="getdetails" id="getdetails" value="">
                </div>
                </form>
                </div>
                </div>
            </div>
        </div>
    </div>
</section>

@stop
@section('ScriptPage')
<script src="{{asset('/assets')}}/bundles/knob.bundle.js"></script> 
<script type="text/javascript">
  agentrecords(0);
  function agentrecords(idval) {
    $(".agentcount").html("Loading...");
    var listurl = "{{url('/agentrecords')}}/"+idval;
    $.getJSON(listurl, function(data) {
      //alert(data.count);
      $(".agentcount").html(data.count);
      $({animatedVal: 0}).animate({animatedVal: data.avgcount}, {
          duration: 3200,
          easing: "swing", 
          step: function() { 
              $(".dial3").val(Math.ceil(data.avgcount)).trigger("change"); 
          }
      });
      $(".dial3").knob();
    });
  }
</script>
@stop