@extends('layouts.station')

@section('title', 'AquaGo — Station Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Good morning, {{ Auth::user()->name }}! 👋</h2>
        <p class="text-muted small mb-0">Here's what's happening with {{ $station->name }} today.</p>
    </div>
    <span class="badge bg-{{ $station->status === 'Open' ? 'success' : 'warning' }} p-2 rounded-pill px-3">
        Status: {{ $station->status }} {{ $station->is_approved ? '• Approved' : '• Pending Approval' }}
    </span>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Today's Orders</small>
            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $todayOrders }}</h3>
            <div class="mt-2 bg-primary rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Total Sales</small>
            <h3 class="fw-bold text-dark mb-0 mt-2">₱{{ number_format($totalSales, 2) }}</h3>
            <div class="mt-2 bg-success rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Pending Orders</small>
            <h3 class="fw-bold text-warning mb-0 mt-2">{{ $pendingOrders }}</h3>
            <div class="mt-2 bg-warning rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Total Products</small>
            <h3 class="fw-bold text-dark mb-0 mt-2">{{ $totalProducts }}</h3>
            <div class="mt-2 bg-info rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Recent Orders</h5>
        <a href="{{ route('station.orders') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">View All</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>{{ $order->customer->name ?? 'Customer' }}</td>
                        <td>{{ $order->items->map(fn($i) => "{$i->quantity}× {$i->product_name}")->implode(', ') }}</td>
                        <td>₱{{ number_format($order->total, 2) }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $order->status }}</span></td>
                        <td><a href="{{ route('station.orders') }}" class="btn btn-sm btn-outline-success">Manage</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
