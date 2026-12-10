@extends('layouts.app')

@section('title', 'AquaGo — Registration: Documents')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light py-5">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 520px; border-radius: 16px;">
        <div class="mb-4">
            <span class="badge bg-success mb-2">Step 3 of 4</span>
            <h3 class="fw-bold text-dark mb-1">Upload Documents</h3>
            <p class="text-muted small">Please upload the required documents for verification.</p>
        </div>
        <form action="{{ route('station.register.documents.post') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Business Permit (PDF, JPG, PNG)</label>
                <input type="file" name="business_permit" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">DTI / SEC Registration</label>
                <input type="file" name="dti_reg" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Valid ID (Owner/Representative)</label>
                <input type="file" name="valid_id" class="form-control">
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('station.register.business-details') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-success px-4" style="background-color: #149463; border-color: #149463;">Submit Registration</button>
            </div>
        </form>
    </div>
</div>
@endsection
