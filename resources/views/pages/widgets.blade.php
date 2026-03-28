@extends('layouts.admin')

@section('title', 'Widgets - CoreUI')

@section('breadcrumb')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb my-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active"><span>Widgets</span></li>
    </ol>
</nav>
@endsection

@section('content')
<div class="row">
    <div class="col-sm-6 col-lg-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="text-end">
                    <svg class="icon icon-xxl">
                        <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-people') }}"></use>
                    </svg>
                </div>
                <div class="fs-4 fw-semibold">87.500</div>
                <div>Visitors</div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="text-end">
                    <svg class="icon icon-xxl">
                        <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-cart') }}"></use>
                    </svg>
                </div>
                <div class="fs-4 fw-semibold">385</div>
                <div>Orders</div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="text-end">
                    <svg class="icon icon-xxl">
                        <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-dollar') }}"></use>
                    </svg>
                </div>
                <div class="fs-4 fw-semibold">$1.999,50</div>
                <div>Revenue</div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="text-end">
                    <svg class="icon icon-xxl">
                        <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-bell') }}"></use>
                    </svg>
                </div>
                <div class="fs-4 fw-semibold">15</div>
                <div>Notifications</div>
            </div>
        </div>
    </div>
</div>
@endsection
