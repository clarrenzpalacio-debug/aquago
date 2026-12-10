@extends('layouts.station')

@section('title', 'AquaGo — Store Profile')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Store Profile</h2>
    <p class="text-muted small mb-0">Manage your water station information.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <form action="{{ route('station.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Water Station Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $station->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Station Type</label>
                <input type="text" name="station_type" class="form-control" value="{{ old('station_type', $station->station_type) }}" required>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $station->location) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Contact Number</label>
                <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number', $station->contact_number) }}" required>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Business Hours</label>
                <input type="text" name="business_hours" class="form-control" value="{{ old('business_hours', $station->business_hours) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Store Availability</label>
                <select name="status" class="form-select">
                    @foreach (['Open', 'Closing Soon', 'Offline'] as $st)
                        <option value="{{ $st }}" {{ $station->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $station->description) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success px-4 rounded-pill fw-semibold" style="background-color: #149463; border-color: #149463;">Save Store Profile</button>
    </form>
</div>
@endsection
