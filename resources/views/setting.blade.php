@extends('layouts.master')
@section('title', 'Setting Update')
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Setting Update</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Settings</li>
            </ol>
        </div>

    </div>
</div>
</div>
<div class="row">
<div class="card overflow-hidden">
    <div class="card-body pt-0">
        
        <div class="row">
            <div class="col-sm-12 pt-3">
                <form  action="{{url('/settingstore')}}" method="post">
                    {{csrf_field()}}  
                <div class="row">
                    <div class="col-lg-4">
                        <div>
                            <label class="font-size-16 text-primary">Projects</label>
                                @foreach($list_idss as $lst)
                                <div class="form-check form-checkbox-outline form-check-primary ms-2 mb-3">
                                    <input class="form-check-input" type="checkbox"
                                        id="lst{{$lst->id}}" value="{{$lst->id}}" name="lists[]" @if($lst->active_status == 0) checked @endif>
                                    <label class="form-check-label" for="lst{{$lst->id}}">
                                        {{$lst->name}}
                                    </label>
                                </div>
                                @endforeach
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div>
                            <label>SLA Seconds</label>
                            <input class="form-control" type="text" value="{{$qsecs}}" name="qsecs" id="qsecs" >
                        </div>
                    </div>

                    
                    <div class="col-lg-3 mt-3">
                        <button type="submit" class="btn btn-primary waves-effect waves-light">Update <i class="mdi mdi-arrow-right ms-1"></i></button>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
@stop




