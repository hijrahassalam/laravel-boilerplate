@extends('layouts.auth')

@section('title', 'Login - CoreUI')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card-group d-block d-md-flex row">
            <div class="card col-md-7 p-4 mb-0">
                <div class="card-body">
                    <h1>Login</h1>
                    <p class="text-body-secondary">Sign In to your account</p>
                    
                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf
                        
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <svg class="icon">
                                    <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-user') }}"></use>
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
                        
                        <div class="input-group mb-4">
                            <span class="input-group-text">
                                <svg class="icon">
                                    <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-lock-locked') }}"></use>
                                </svg>
                            </span>
                            <input class="form-control @error('password') is-invalid @enderror" 
                                   type="password" 
                                   name="password"
                                   placeholder="Password"
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <button class="btn btn-primary px-4" type="submit">Login</button>
                            </div>
                            <div class="col-6 text-end">
                                <a href="{{ route('password.request') }}" class="btn btn-link px-0">Forgot password?</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <div class="card col-md-5 text-white bg-primary py-5">
                <div class="card-body text-center">
                    <div>
                        <h2>Welcome!</h2>
                        <p>Login with your credentials to access the dashboard.</p>
                        <p class="small mt-3">Demo Accounts:<br>
                            <strong>Superadmin:</strong> superadmin@example.com<br>
                            <strong>Admin:</strong> admin@example.com<br>
                            <strong>Member:</strong> member@example.com<br>
                            <strong>Password:</strong> password
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('sweetalert::alert')
@endpush
