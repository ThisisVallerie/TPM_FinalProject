@extends('layouts.master')
 
@section('title', 'Register')
 
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="auth-section">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus display-4 text-primary"></i>
                    <h3 class="mt-3">Create Account</h3>
                    <p class="text-muted">Join us to start shopping</p>
                </div>
                
                <form action="/register" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="name" class="form-control form-control-modern border-start-0" 
                                   id="name" placeholder="Enter your full name" required>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
 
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

                    <div class="mb-3">
                        <label for="phone_number" class="form-label fw-semibold">Phone Number</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-telephone"></i>
                            </span>
                            <input type="tel" name="phone_number" class="form-control form-control-modern border-start-0" 
                                   id="phone_number" placeholder="08123456789" pattern="[0-9]{10,13}">
                        </div>
                        <small class="text-muted">Optional - 10-13 digits</small>
                        @error('phone_number')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
 
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control form-control-modern border-start-0" 
                                   id="password" placeholder="Create a strong password" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
 
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-light">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" name="password_confirmation" class="form-control form-control-modern border-start-0" 
                                   id="password_confirmation" placeholder="Confirm your password" required>
                        </div>
                    </div>
 
                    <button type="submit" class="btn btn-primary-modern btn-modern w-100 mb-3">
                        <i class="bi bi-person-plus"></i> Create Account
                    </button>
                    
                    <div class="text-center">
                        <p class="mb-0">Already have an account? 
                            <a href="/login" class="text-decoration-none fw-semibold">Sign in here</a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection