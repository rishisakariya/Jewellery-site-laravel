@extends('layouts.app')

@section('content')
<!-- Alert Messages -->
<x-alert type="success" position="right" />
<x-alert type="error" position="right" />
<x-alert type="info" position="right" />

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h2 class="mb-2">Enter OTP</h2>
                        <p class="text-muted">Please enter the 6-digit OTP sent to your email</p>
                    </div>
                    
                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        
                        <input type="hidden" name="email" value="{{ $email }}">
                        
                        <div class="mb-3">
                            <label for="otp" class="form-label">6-Digit OTP</label>
                            <input type="text" class="form-control @error('otp') is-invalid @enderror" 
                                   id="otp" name="otp" maxlength="6" pattern="[0-9]{6}" 
                                   placeholder="Enter 6-digit OTP" required autofocus>
                            @error('otp')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                            <small class="text-muted">The OTP will expire in 15 minutes</small>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" minlength="8" required>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation" minlength="8" required>
                        </div>
                        
                        <button type="submit" class="btn btn-outline-dark w-100 py-2">
                            <i class="fas fa-key me-2"></i> Reset Password
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="mb-2">Didn't receive the OTP?</p>
                        <form method="POST" action="{{ route('password.resend-otp') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-link text-primary fw-bold p-0" style="font-family: inherit; text-decoration: none !important;">
                                <i class="fas fa-redo me-1"></i> Resend OTP
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
