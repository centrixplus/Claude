@extends('layouts.master')
@section('title', 'Real Time Data')
@section('StylePage')
@stop
@section('pageBody')
<div class="row">
<div class="col-lg-3">
    <div class="card border border-primary">
        <div class="card-body text-center">
            <h5 class="mb-2 text-primary">AGENTS LOGGED IN</h5>
            <h1 class="text-primary mb-0">{{$actives}}</h1>
        </div>
    </div>
</div>
<div class="col-lg-3">
    <div class="card border border-success">
        <div class="card-body text-center">
            <h5 class="mb-2 text-success">ACTIVE CALLS</h5>
            <h1 class="text-success mb-0">{{$lives}}</h1>
        </div>
    </div>
</div>
<div class="col-lg-3">
    <div class="card border border-info">
        <div class="card-body text-center">
            <h5 class="mb-2 text-info">CALLS WAITING</h5>
            <h1 class="text-info mb-0">{{$waits}}</h1>
        </div>
    </div>
</div>
<div class="col-lg-3">
    <div class="card border border-warning">
        <div class="card-body text-center">
            <h5 class="mb-2 text-warning">CALLS PAUSED</h5>
            <h1 class="text-warning mb-0">{{$pauses}}</h1>
        </div>
    </div>
</div>
<div class="col-lg-3">
    <div class="card border border-secondary">
        <div class="card-body text-center">
            <h5 class="mb-2 text-secondary">CALLS IN IVR</h5>
            <h1 class="text-secondary mb-0">0</h1>
        </div>
    </div>
</div>
<div class="col-lg-3">
    <div class="card border border-danger">
        <div class="card-body text-center">
            <h5 class="mb-2 text-danger">CALLS IN INBOUND</h5>
            <h1 class="text-danger mb-0">0</h1>
        </div>
    </div>
</div>
</div>
@stop
@section('ScriptPage')    
@stop