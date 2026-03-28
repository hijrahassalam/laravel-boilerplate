@extends('layouts.auth')

@section('title', 'Forgot Password - CoreUI')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <div class="card-body">
                <h1>Forgot Password</h1>
                <p class="text-body-secondary">Enter your email to reset your password</p>
                
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <svg class="icon">
                                <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-envelope-closed') }}"></use>
                            </svg>
                        </span>
                        <input class="form-control @error('email') is-invalid @enderror" 
                               type="email" 
                               name="email" 
                               placeholder="Email"
                               value="{{ old('email') }}"
                               required 
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <button class="btn btn-primary px-4" type="submit">Send Reset Link</button>
                        </div>
                        <div class="col-6 text-end">
                            <a href="{{ route('login') }}" class="btn btn-link px-0">Back to Login</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('sweetalert::alert')
@endpush
