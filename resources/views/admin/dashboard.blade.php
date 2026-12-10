@extends('layouts.admin')

@section('title', 'AquaGo — Admin Dashboard')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Good morning, {{ Auth::user()->name }}! 👋</h2>
    <p class="text-muted small mb-0">Here's what's happening across the AquaGo platform today.</p>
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
            <small class="text-muted fw-semibold">Pending Applications</small>
            <h3 class="fw-bold text-warning mb-0 mt-2">{{ $pendingApplications }}</h3>
            <div class="mt-2 bg-warning rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Reported Issues</small>
            <h3 class="fw-bold text-danger mb-0 mt-2">{{ $reportedIssues }}</h3>
            <div class="mt-2 bg-danger rounded-pill" style="height: 4px; width: 40px;"></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Recent Orders</h6>
                <a href="{{ route('admin.orders') }}" class="small text-primary text-decoration-none fw-semibold">View all &rarr;</a>
            </div>
            @forelse ($recentOrders as $order)
                <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center mb-2">
                    <div>
                        <div class="fw-bold small">{{ $order->order_code }} • {{ $order->customer->name ?? 'Customer' }}</div>
                        <small class="text-muted">{{ $order->station->name ?? 'Station' }}</small>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-primary small">₱{{ number_format($order->total, 2) }}</span>
                        <div class="text-muted" style="font-size: 11px;">{{ $order->status }}</div>
                    </div>
                </div>
            @empty
                <p class="text-muted small">No recent orders.</p>
            @endforelse
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 h-100">
            <h6 class="fw-bold mb-3">Pending Actions</h6>
            <div class="list-group list-group-flush small">
                <div class="list-group-item d-flex justify-content-between px-0 py-2">
                    <span>{{ $pendingApplications }} station applications awaiting approval</span>
                    <a href="{{ route('admin.stations') }}" class="text-primary fw-semibold text-decoration-none">Review</a>
                </div>
                <div class="list-group-item d-flex justify-content-between px-0 py-2">
                    <span>{{ $reportedIssues }} reported issues need attention</span>
                    <a href="{{ route('admin.reports') }}" class="text-primary fw-semibold text-decoration-none">Review</a>
                </div>
                <div class="list-group-item d-flex justify-content-between px-0 py-2">
                    <span>{{ $openTickets }} support conversations open</span>
                    <a href="{{ route('admin.messages') }}" class="text-primary fw-semibold text-decoration-none">Review</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
