@extends('layouts.app')

@section('title', 'AquaGo — Admin Log In')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 420px; border-radius: 16px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1" style="color: #6b4fd1;">💧 AquaGo Admin</h3>
            <p class="text-muted small">Secure access for AquaGo administrators</p>
        </div>

        @include('partials.alerts')

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Admin Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@aquago.ph') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" value="password" required>
            </div>
            <button type="submit" class="btn w-100 py-2 fw-semibold text-white mb-3" style="background-color: #6b4fd1;">Sign In</button>
        </form>
        <div class="text-center">
            <a href="{{ route('intro') }}" class="small text-decoration-none text-muted">← Back to role selection</a>
        </div>
    </div>
</div>
@endsection
