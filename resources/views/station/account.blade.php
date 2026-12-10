@extends('layouts.station')

@section('title', 'AquaGo — Seller Account')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Account</h2>
    <p class="text-muted small mb-0">View and manage your station partner account.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <form action="{{ route('station.account.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label small fw-semibold">Owner Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Phone Number</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="d-flex justify-content-between align-items-center pt-2">
            <button type="submit" class="btn btn-success rounded-pill px-4" style="background-color: #149463; border-color: #149463;">Save Account</button>
        </div>
    </form>
</div>
@endsection
