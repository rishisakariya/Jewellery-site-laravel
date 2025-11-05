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
                        <h2 class="mb-2">Welcome Back</h2>
                        <p class="text-muted">Please enter your credentials to login</p>
                    </div>
                    
                    <form method="POST" action="{{ route('login.post') }}" id="login-form">
                        @csrf
                        @if(request('redirect'))
                            <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                        @endif
                        @if(request('wishlist_add'))
                            <input type="hidden" name="wishlist_add" value="{{ request('wishlist_add') }}">
                        @endif
                        @if(request('cart_add'))
                            <input type="hidden" name="cart_add" value="{{ request('cart_add') }}">
                        @endif
                        @if(session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif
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
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label">Password</label>
                                <a href="{{ route('password.request') }}" class="text-decoration-none small text-muted" style="font-family: inherit;">
                                    Forgot password?
                                </a>
                            </div>
                            <div class="position-relative">
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" required style="padding-right: 45px;">
                                <button type="button" class="btn btn-link position-absolute text-muted" 
                                        style="right: 5px; top: 50%; transform: translateY(-50%); z-index: 10; text-decoration: none; padding: 0.375rem 0.5rem;" 
                                        onclick="togglePassword('password', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline-dark w-100 py-2" id="loginBtn">
                            <span class="btn-text">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Logging in...
                            </span>
                        </button>
                    </form>
                    
                    <script>
                        // Password visibility toggle
                        function togglePassword(inputId, button) {
                            const input = document.getElementById(inputId);
                            const icon = button.querySelector('i');
                            
                            if (input.type === 'password') {
                                input.type = 'text';
                                icon.classList.remove('fa-eye');
                                icon.classList.add('fa-eye-slash');
                            } else {
                                input.type = 'password';
                                icon.classList.remove('fa-eye-slash');
                                icon.classList.add('fa-eye');
                            }
                        }

                        document.getElementById('login-form').addEventListener('submit', function(e) {
                            const btn = document.getElementById('loginBtn');
                            const btnText = btn.querySelector('.btn-text');
                            const btnLoading = btn.querySelector('.btn-loading');
                            
                            btnText.classList.add('d-none');
                            btnLoading.classList.remove('d-none');
                            btn.disabled = true;
                        });
                    </script>
                    
                    <div class="text-center mt-4">
                        <p class="mb-0">Don't have an account? 
                            <a href="{{ route('register') }}" class="text-primary fw-bold" style="font-family: inherit; text-decoration: none !important;">Sign up</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
