@extends('layouts.master')
 
@section('title', 'Login')
 
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="auth-section">
                <div class="text-center mb-4">
                    <i class="bi bi-box-arrow-in-right display-4 text-primary"></i>
                    <h3 class="mt-3">Welcome Back</h3>
                    <p class="text-muted">Sign in to your account</p>
                </div>
                
                <form action="/login" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control form-control-modern border-start-0" 
                                   id="email" placeholder="Enter your email" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
 
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control form-control-modern border-start-0" 
                                   id="password" placeholder="Enter your password" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
 
                    <button type="submit" class="btn btn-primary-modern btn-modern w-100 mb-3">
                        <i class="bi bi-box-arrow-in-right"></i> Sign In
                    </button>
                    
                    <div class="text-center">
                        <p class="mb-0">Don't have an account? 
                            <a href="/register" class="text-decoration-none fw-semibold">Create one here</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection