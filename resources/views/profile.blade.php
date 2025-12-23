@extends('layouts.master')
@section('title', 'Profile Update')
@section('pageBody')
<div class="row">
<div class="col-12">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0 font-size-18">Profile Update</h4>

        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="text-muted">Profile Update</li>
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
                <form  action="{{url('/profile/update')}}" method="post" enctype="multipart/form-data">
                    {{csrf_field()}}  
                <div class="row">
                    <div class="col-lg-3">
                        <div>
                            <label>Name</label>
                            <input class="form-control" type="text" value="{{$user->name}}" name="name" id="name" readonly="">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div>
                            <label>User ID</label>
                            <input class="form-control" type="text" value="{{$user->email}}" name="email" id="email" readonly="">
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div>
                            <label>New Password</label>
                            <input class="form-control" type="password"  name="password" id="password" placeholder="Enter New Password">
                            <input type="hidden" name="password1" value="{{$user->password}}">
                            <input type="hidden" name="userid" value="{{$user->id}}">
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




