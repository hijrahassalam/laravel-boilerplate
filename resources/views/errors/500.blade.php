@extends('layouts.app')

@section('title', '500 - Internal Server Error')

@section('body')
<div class="bg-body-tertiary min-vh-100 d-flex flex-row align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <span class="clearfix">
                    <h1 class="float-start display-3 me-4">500</h1>
                    <h4 class="pt-3">Houston, we have a problem!</h4>
                    <p class="text-body-secondary">The page you are looking for is temporarily unavailable.</p>
                </span>
                <div class="input-group">
                    <input class="form-control" id="prependedInput" type="text" placeholder="What are you looking for?">
                    <button class="btn btn-info" type="button">Search</button>
                </div>
                <div class="mt-3">
                    <a href="{{ url('/') }}" class="btn btn-primary">
                        <svg class="icon">
                            <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-home') }}"></use>
                        </svg> Go to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
