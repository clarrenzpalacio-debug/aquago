@extends('layouts.admin')

@section('title', 'AquaGo — Admin Account')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Admin Account</h2>
    <p class="text-muted small mb-0">Manage your administrator profile and account security.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold" style="width: 56px; height: 56px; background-color: #6b4fd1;">
            {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <div>
            <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
            <div class="text-muted small">Super Admin • {{ $user->email }}</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <h6 class="fw-bold mb-3">Change Administrator Password</h6>
    <form action="{{ route('admin.account.password') }}" method="POST" style="max-width: 440px;">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label small fw-semibold">Current Password</label>
            <input type="password" name="current_password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">New Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Confirm New Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn text-white rounded-pill px-4" style="background-color: #6b4fd1;">Update Password</button>
    </form>
</div>
@endsection
