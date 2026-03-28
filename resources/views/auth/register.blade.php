@extends('layouts.auth')

@section('title', 'Register - CoreUI')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-body p-4">
                <h1>Register</h1>
                <p class="text-body-secondary">Create your account</p>
                
                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="input-group mb-3">
                        <span class="input-group-text">
                            <svg class="icon">
                                <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-user') }}"></use>
                            </svg>
                        </span>
                        <input class="form-control @error('name') is-invalid @enderror" 
                               type="text" 
                               name="name"
                               placeholder="Name"
                               value="{{ old('name') }}"
                               required 
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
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
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="input-group mb-3">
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
                    
                    <div class="input-group mb-4">
                        <span class="input-group-text">
                            <svg class="icon">
                                <use xlink:href="{{ asset('coreui/node_modules/@coreui/icons/sprites/free.svg#cil-lock-locked') }}"></use>
                            </svg>
                        </span>
                        <input class="form-control" 
                               type="password" 
                               name="password_confirmation"
                               placeholder="Repeat password"
                               required>
                    </div>
                    
                    <div class="d-grid">
                        <button class="btn btn-success" type="submit">Create Account</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="text-center">
            <p class="text-body-secondary">Already have an account? 
                <a href="{{ route('login') }}">Login here</a>
            </p>
        </div>
    </div>
</div>
@endsection
