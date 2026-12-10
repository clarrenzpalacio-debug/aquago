@extends('layouts.app')

@section('title', 'AquaGo — Registration: Business Details')

@section('body')
<div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center bg-light py-5">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 520px; border-radius: 16px;">
        <div class="mb-4">
            <span class="badge bg-success mb-2">Step 2 of 4</span>
            <h3 class="fw-bold text-dark mb-1">Business Details</h3>
            <p class="text-muted small">Provide details about your water station.</p>
        </div>
        @include('partials.alerts')
        <form action="{{ route('station.register.business-details.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label small fw-semibold">Type of Station *</label>
                <select name="station_type" class="form-select" required>
                    <option value="Purified & Mineral">Purified & Mineral</option>
                    <option value="Purified Water">Purified Water</option>
                    <option value="Alkaline & Mineral">Alkaline & Mineral</option>
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label small fw-semibold">Opening Time *</label>
                    <input type="text" name="open_time" class="form-control" value="8:00 AM" required>
                </div>
                <div class="col-6">
                    <label class="form-label small fw-semibold">Closing Time *</label>
                    <input type="text" name="close_time" class="form-control" value="8:00 PM" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label small fw-semibold">Description (optional)</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Tell us more about your station..."></textarea>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('station.register.basic-info') }}" class="btn btn-outline-secondary">Back</a>
                <button type="submit" class="btn btn-success px-4" style="background-color: #149463; border-color: #149463;">Next: Documents</button>
            </div>
        </form>
    </div>
</div>
@endsection
