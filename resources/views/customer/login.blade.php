@extends('layouts.app')

@section('title', 'AquaGo — Customer Log In')

@section('body')
<div class="auth-wrapper">
    <div class="auth-split-card">
        <!-- Left Illustration Panel (Figma Page 10) -->
        <div class="auth-sidebar-panel">
            <div>
                <a href="{{ route('intro') }}" class="brand text-primary mb-4 d-inline-block text-decoration-none">
                    <span class="fs-4 me-1">💧</span> AquaGo
                </a>
                <h2>Good to<br>see you again!</h2>
                <p>Log in to your account and continue your water journey.</p>
            </div>
            
            <div class="text-center my-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 140px; height: 140px; background: rgba(255, 255, 255, 0.4); box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);">
                    <span style="font-size: 70px;">🚰</span>
                </div>
            </div>

            <div class="small text-muted">
                AquaGo &copy; {{ date('Y') }}
            </div>
        </div>

        <!-- Right Form Panel (Figma Page 10) -->
        <div class="auth-form-panel">
            <h3 class="fw-bold text-dark mb-1">Log In</h3>
            <p class="text-muted small mb-4">Welcome back! Please enter your details.</p>

            @include('partials.alerts')

            <form action="{{ route('customer.login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email', 'pikachu@gmail.com') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="loginPassword" class="form-control border-end-0" placeholder="Enter your password" value="password" required>
                        <span class="input-group-text bg-white border-start-0 text-muted" style="cursor: pointer;" onclick="togglePasswordVisibility('loginPassword')">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('intro') }}" class="small text-muted text-decoration-none">← Role selection</a>
                    <a href="#" class="small text-primary text-decoration-none fw-semibold">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm mb-4">
                    Log in
                </button>

                <div class="text-center text-muted small mb-3 position-relative">
                    <span class="bg-white px-3 position-relative" style="z-index: 1;">or continue with</span>
                    <hr class="position-absolute w-100 top-50 start-0 m-0" style="z-index: 0;">
                </div>

                <div class="d-flex flex-column gap-2 mb-4">
                    <button type="button" class="btn-social">
                        <i class="bi bi-google text-danger"></i> Continue with Google
                    </button>
                    <button type="button" class="btn-social">
                        <i class="bi bi-apple text-dark"></i> Continue with Apple
                    </button>
                </div>

                <div class="text-center small text-muted">
                    Don't have an account? 
                    <a href="{{ route('customer.signup') }}" class="text-primary fw-semibold text-decoration-none">Sign up</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
