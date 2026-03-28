@extends('layouts.admin')

@section('title', 'Colors - CoreUI')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active"><span>Colors</span></li>
    </ol>
</nav>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <strong>Theme Colors</strong>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-primary">Primary</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-secondary">Secondary</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-success">Success</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-danger">Danger</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-dark bg-warning">Warning</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-info">Info</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-dark bg-light">Light</div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="p-3 text-white bg-dark">Dark</div>
            </div>
        </div>
    </div>
</div>
@endsection
