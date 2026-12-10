@extends('layouts.app')

@section('title', 'AquaGo — Customer Sign Up')

@section('body')
<div class="auth-wrapper">
    <div class="auth-split-card">
        <!-- Left Illustration Panel (Figma Page 11) -->
        <div class="auth-sidebar-panel">
            <div>
                <a href="{{ route('intro') }}" class="brand text-primary mb-4 d-inline-block text-decoration-none">
                    <span class="fs-4 me-1">💧</span> AquaGo
                </a>
                <h2>Fresh Water<br>Brighter Days</h2>
                <p>Create your account and enjoy convenient water delivery services.</p>
            </div>
            
            <div class="text-center my-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 140px; height: 140px; background: rgba(255, 255, 255, 0.4); box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);">
                    <span style="font-size: 70px;">💧</span>
                </div>
            </div>

            <div class="small text-muted">
                AquaGo &copy; {{ date('Y') }}
            </div>
        </div>

        <!-- Right Form Panel (Figma Page 11) -->
        <div class="auth-form-panel">
            <h3 class="fw-bold text-dark mb-1">Sign Up</h3>
            <p class="text-muted small mb-4">Join AquaGo today.</p>

            @include('partials.alerts')

            <form action="{{ route('customer.signup.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your full name" value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email address" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label small text-muted fw-semibold">Mobile Number</label>
                    <input type="text" name="phone" class="form-control" placeholder="+63 912 345 6789" value="{{ old('phone') }}" required>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="signupPassword" class="form-control border-end-0" placeholder="Create a password (min 6 chars)" required>
                        <span class="input-group-text bg-white border-start-0 text-muted" style="cursor: pointer;" onclick="togglePasswordVisibility('signupPassword')">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 rounded-3 fw-semibold shadow-sm mb-4">
                    Sign up
                </button>

                <div class="text-center small text-muted">
                    Already have an account? 
                    <a href="{{ route('customer.login') }}" class="text-primary fw-semibold text-decoration-none">Log in</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
