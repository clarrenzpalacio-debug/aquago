@extends('layouts.app')

@section('title', 'AquaGo — Registration Submitted')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light py-5">
    <div class="card shadow-sm border-0 p-5 text-center" style="width: 100%; max-width: 560px; border-radius: 20px;">
        <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold fs-2 mx-auto mb-4" style="width: 80px; height: 80px;">✓</div>
        <h3 class="fw-bold text-dark mb-2">Application Submitted!</h3>
        <p class="text-muted small mb-4">Your water station registration is now under review by the AquaGo Admin team. You will be notified once approved.</p>
        <div class="d-grid gap-2">
            <a href="{{ route('station.dashboard') }}" class="btn btn-success py-2 fw-semibold" style="background-color: #149463; border-color: #149463;">Go to Station Dashboard (Preview)</a>
            <a href="{{ route('intro') }}" class="btn btn-light text-muted btn-sm mt-2">← Back to role selection</a>
        </div>
    </div>
</div>
@endsection
