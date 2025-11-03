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
                        <h2 class="mb-2">Reset Password</h2>
                        <p class="text-muted">Enter your email address and we'll send you a 6-digit OTP</p>
                    </div>
                    
                    <form method="POST" action="{{ route('password.send-otp') }}" id="sendOtpForm">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required autofocus>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-outline-dark w-100 py-2" id="sendOtpBtn">
                            <span class="btn-text">
                                <i class="fas fa-paper-plane me-2"></i> Send OTP
                            </span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Sending OTP...
                            </span>
                        </button>
                    </form>
                    
                    <script>
                        document.getElementById('sendOtpForm').addEventListener('submit', function(e) {
                            const btn = document.getElementById('sendOtpBtn');
                            const btnText = btn.querySelector('.btn-text');
                            const btnLoading = btn.querySelector('.btn-loading');
                            
                            // Show loading state
                            btnText.classList.add('d-none');
                            btnLoading.classList.remove('d-none');
                            btn.disabled = true;
                        });
                    </script>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0">Remember your password? 
                            <a href="{{ route('login') }}" class="text-primary fw-bold" style="font-family: inherit; text-decoration: none !important;">Login</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
