@extends('layouts.app')

@section('title', 'AquaGo — Registration: Basic Info')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light py-5">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 520px; border-radius: 16px;">
        <div class="mb-4">
            <span class="badge bg-success mb-2">Step 1 of 4</span>
            <h3 class="fw-bold text-dark mb-1">Basic Information</h3>
            <p class="text-muted small">Tell us about your water station.</p>
        </div>
        @include('partials.alerts')
        <form action="{{ route('station.register.basic-info.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Water Station Name *</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. BlueSpring Water Refilling" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Owner / Business Name *</label>
                <input type="text" name="owner_name" class="form-control" placeholder="e.g. Juan Dela Cruz" value="{{ old('owner_name') }}" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Contact Number *</label>
                    <input type="text" name="contact_number" class="form-control" placeholder="+63 912 345 6789" value="{{ old('contact_number') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="station@gmail.com" value="{{ old('email') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Location / Address *</label>
                <input type="text" name="location" class="form-control" placeholder="e.g. Canlanipa Road, Surigao City" value="{{ old('location') }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Account Password *</label>
                <input type="password" name="password" class="form-control" placeholder="Create password (min 6 chars)" required>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('station.register.welcome') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-success px-4" style="background-color: #149463; border-color: #149463;">Next: Business Details</button>
            </div>
        </form>
    </div>
</div>
@endsection
