@extends('layouts.customer')

@section('title', 'AquaGo — Saved Stations')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Saved Stations</h2>
    <p class="text-muted small mb-0">Quick access to your favorite water stations.</p>
</div>

<!-- Saved Stations List (Figma Page 7) -->
<div class="saved-stations-list">
    @forelse ($savedStations as $station)
        <div class="saved-station-item shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center flex-shrink-0 shadow-sm" style="width: 58px; height: 58px; font-size: 26px;">
                    🏪
                </div>
                <div>
                    <h6 class="fw-bold mb-1 text-dark">{{ $station->name }}</h6>
                    <div class="text-warning small mb-1">
                        <i class="bi bi-star-fill"></i> {{ number_format($station->rating, 1) }} Stars
                    </div>
                    <div class="text-muted small">{{ $station->location }} • {{ $station->business_hours }}</div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('customer.saved.toggle', $station) }}" method="POST">
                    @csrf
                    <button class="btn btn-link text-danger p-0 border-0" type="submit" title="Remove from favorites">
                        <i class="bi bi-suit-heart-fill fs-5"></i>
                    </button>
                </form>
                <a href="{{ route('customer.order', ['station_id' => $station->id]) }}" class="btn btn-primary btn-sm px-4 rounded-pill fw-semibold shadow-sm">
                    Order Now
                </a>
            </div>
        </div>
    @empty
        <div class="card p-4 text-center text-muted">
            You have no saved stations yet. <a href="{{ route('customer.discover') }}" class="text-primary fw-semibold">Browse stations</a>
        </div>
    @endforelse
</div>
@endsection
