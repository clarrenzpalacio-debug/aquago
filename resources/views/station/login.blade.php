@extends('layouts.app')

@section('title', 'AquaGo — Water Station Log In')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 420px; border-radius: 16px;">
        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1" style="color: #149463;">💧 AquaGo Station</h3>
            <p class="text-muted small">Log in to manage your water refilling station</p>
        </div>

        @include('partials.alerts')

        <form action="{{ route('station.login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Station Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', 'bluewave.refilling@gmail.com') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Password</label>
                <input type="password" name="password" class="form-control" value="password" required>
            </div>
            <button type="submit" class="btn btn-success w-100 py-2 fw-semibold text-white mb-3" style="background-color: #149463; border-color: #149463;">Log In as Station</button>
        </form>
        <div class="text-center small">
            <p class="text-muted mb-2">New station partner? <a href="{{ route('station.register.welcome') }}" class="text-success fw-semibold text-decoration-none">Register here</a></p>
            <a href="{{ route('intro') }}" class="text-decoration-none text-muted">← Back to role selection</a>
        </div>
    </div>
</div>
@endsection
