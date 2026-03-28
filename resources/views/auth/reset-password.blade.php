@extends('layouts.auth')

@section('title', 'Reset Password - CoreUI')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <div class="card-body">
                <h1>Reset Password</h1>
                <p class="text-body-secondary">Enter your new password</p>
                
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input type="hidden" name="email" value="{{ $email }}">
                    
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <svg class="icon">
                                <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-lock-locked') }}"></use>
                            </svg>
                        </span>
                        <input class="form-control @error('password') is-invalid @enderror" 
                               type="password" 
                               name="password" 
                               placeholder="New Password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="input-group mb-4">
                        <span class="input-group-text">
                            <svg class="icon">
                                <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-lock-locked') }}"></use>
                            </svg>
                        </span>
                        <input class="form-control" 
                               type="password" 
                               name="password_confirmation" 
                               placeholder="Confirm Password"
                               required>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <button class="btn btn-primary px-4" type="submit">Reset Password</button>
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
