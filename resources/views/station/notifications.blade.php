@extends('layouts.station')

@section('title', 'AquaGo — Notifications')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Notifications</h2>
    <p class="text-muted small mb-0">Stay updated on orders, low stock alerts, and station activity.</p>
</div>

<div class="d-flex flex-column gap-3">
    @foreach ($recentOrders as $order)
        <div class="card p-3 border-0 shadow-sm rounded-4 bg-white">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold text-dark small">Order {{ $order->order_code }} ({{ $order->status }})</div>
                    <div class="text-muted small">Placed by {{ $order->customer->name ?? 'Customer' }} • ₱{{ number_format($order->total, 2) }}</div>
                </div>
                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
            </div>
        </div>
    @endforeach

    @foreach ($lowStockProducts as $prod)
        <div class="card p-3 border-0 shadow-sm rounded-4 bg-warning-subtle">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold text-dark small">Low Stock Alert: {{ $prod->name }}</div>
                    <div class="text-muted small">Only {{ $prod->stock }} units remaining in inventory.</div>
                </div>
                <a href="{{ route('station.products') }}" class="btn btn-sm btn-warning rounded-pill">Restock</a>
            </div>
        </div>
    @endforeach
</div>
@endsection
