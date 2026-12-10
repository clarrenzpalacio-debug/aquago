@extends('layouts.station')

@section('title', 'AquaGo — Station Settings')

@section('content')
<h2 class="fw-bold text-dark mb-1">Station Settings</h2>
<p class="text-muted small mb-4">Manage operating preferences, notifications, and security</p>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h5 class="fw-bold mb-3">Operating Status</h5>
    <div class="form-check form-switch mb-3">
        <input class="form-check-input" type="checkbox" id="openStatus" checked>
        <label class="form-check-label fw-medium" for="openStatus">Accepting Orders Online</label>
    </div>
    <button class="btn btn-success btn-sm px-4" style="background-color: #149463; border-color: #149463;">Save Settings</button>
</div>
@endsection
