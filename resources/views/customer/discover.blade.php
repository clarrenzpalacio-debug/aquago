@extends('layouts.customer')

@section('title', 'AquaGo — Customer Home / Discover Stations')

@section('content')
<!-- Hero Banner (Figma Page 3) -->
<div class="hero-banner mb-4">
    <div class="row align-items-center">
        <div class="col-lg-7">
            <h1>Fresh Water<br>Delivered to Your Door</h1>
            <p>Find trusted water stations near you and enjoy convenient, reliable delivery.</p>
            <div class="d-flex flex-wrap gap-3">
                <div class="feature-pill">
                    <div class="feature-pill-icon"><i class="bi bi-truck"></i></div>
                    <div>
                        <div class="feature-pill-text">Fast Delivery</div>
                        <div class="feature-pill-sub">Get your orders on time</div>
                    </div>
                </div>
                <div class="feature-pill">
                    <div class="feature-pill-icon"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="feature-pill-text">Trusted Stations</div>
                        <div class="feature-pill-sub">Verified and loved</div>
                    </div>
                </div>
                <div class="feature-pill">
                    <div class="feature-pill-icon"><i class="bi bi-credit-card-2-front"></i></div>
                    <div>
                        <div class="feature-pill-text">Secure Payments</div>
                        <div class="feature-pill-sub">Multiple payment options</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 text-center d-none d-lg-block">
            <div class="d-inline-block position-relative">
                <div class="rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 220px; height: 220px; background: radial-gradient(circle, #e0f2fe 0%, #bae6fd 100%);">
                    <span style="font-size: 110px;">💧</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid: Recommended Stations + Recent Order Widget -->
<div class="row g-4">
    <div class="col-xl-9 col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold text-dark mb-0">
                @if (!empty($search))
                    Search Results for "{{ $search }}"
                @else
                    Recommended Water Stations
                @endif
            </h5>
            <a href="{{ route('customer.discover') }}" class="text-decoration-none fw-semibold small text-primary">View all &rarr;</a>
        </div>

        <div class="row g-3">
            @forelse ($stations as $station)
                @php
                    $isSaved = Auth::user()->savedStations->contains($station->id);
                @endphp
                <div class="col-md-4 col-sm-6">
                    <div class="station-card h-100 d-flex flex-column">
                        <div class="bg-primary-subtle d-flex align-items-center justify-content-center station-card-img position-relative" style="font-size: 48px;">
                            🏪
                            <form action="{{ route('customer.saved.toggle', $station) }}" method="POST" class="position-absolute top-0 end-0 m-2">
                                @csrf
                                <button type="submit" class="btn btn-light btn-sm rounded-circle shadow-sm" title="{{ $isSaved ? 'Remove from saved' : 'Save station' }}">
                                    <i class="bi {{ $isSaved ? 'bi-heart-fill text-danger' : 'bi-heart text-muted' }}"></i>
                                </button>
                            </form>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <div class="d-flex align-items-center gap-1 text-warning small">
                                    <i class="bi bi-star-fill"></i>
                                    <span class="fw-bold text-dark">{{ number_format($station->rating, 1) }} stars</span>
                                </div>
                                <span class="badge bg-{{ $station->status === 'Open' ? 'success' : 'secondary' }}-subtle text-{{ $station->status === 'Open' ? 'success' : 'secondary' }}" style="font-size: 10px;">
                                    {{ $station->status }}
                                </span>
                            </div>
                            <h6 class="fw-bold mb-1 text-dark">{{ $station->name }}</h6>
                            <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $station->location }}</p>
                            <a href="{{ route('customer.messages', ['station_id' => $station->id]) }}" class="text-muted small mb-3 text-decoration-none">
                                <i class="bi bi-chat-dots"></i> Chat with us
                            </a>
                            <div class="mt-auto">
                                <a href="{{ route('customer.order', ['station_id' => $station->id]) }}" class="btn btn-primary w-100 btn-sm rounded-3 fw-semibold">Select Station</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card p-4 text-center text-muted">No water stations found matching your search.</div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Recent Order Floating Widget (Figma Page 3) -->
    <div class="col-xl-3 col-lg-4">
        <div class="card p-3 border-0 shadow-sm rounded-4">
            @if ($recentOrder)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-dark mb-0">Recent Order</h6>
                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill" style="font-size: 11px;">
                        {{ $recentOrder->status }}
                    </span>
                </div>
                <div class="fw-bold text-primary mb-1">{{ $recentOrder->order_code }}</div>
                <div class="text-muted small mb-1">
                    {{ $recentOrder->items->map(fn($i) => "{$i->quantity} × {$i->product_name}")->implode(', ') }}
                </div>
                <div class="text-muted small mb-3">{{ $recentOrder->station->name ?? 'Water Station' }}</div>
                <div class="d-flex justify-content-between align-items-center pt-2 border-top mb-3">
                    <span class="text-muted small">Total</span>
                    <span class="fw-bold text-dark fs-6">₱{{ number_format($recentOrder->total, 2) }}</span>
                </div>
                <a href="{{ route('customer.tracking', ['order_id' => $recentOrder->id]) }}" class="btn btn-primary w-100 btn-sm rounded-3 fw-semibold shadow-sm">
                    <i class="bi bi-geo-alt-fill me-1"></i> Track Order
                </a>
            @else
                <h6 class="fw-bold text-dark mb-2">Recent Order</h6>
                <p class="text-muted small mb-3">You haven't placed an order yet.</p>
                <a href="{{ route('customer.order') }}" class="btn btn-primary w-100 btn-sm rounded-3 fw-semibold">Order Water Now</a>
            @endif
        </div>
    </div>
</div>
@endsection
