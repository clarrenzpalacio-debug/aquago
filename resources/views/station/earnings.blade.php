@extends('layouts.station')

@section('title', 'AquaGo — Earnings / Sales')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Earnings / Sales</h2>
    <p class="text-muted small mb-0">Track sales, payouts, and order performance.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Total Earnings</small>
            <h3 class="fw-bold text-success mb-0 mt-2">₱{{ number_format($totalEarnings, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Total Orders</small>
            <h3 class="fw-bold text-primary mb-0 mt-2">{{ $totalOrders }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Average Order</small>
            <h3 class="fw-bold text-warning mb-0 mt-2">₱{{ number_format($averageOrder, 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3">
            <small class="text-muted fw-semibold">Completed</small>
            <h3 class="fw-bold text-dark mb-0 mt-2">{{ $completedOrders }}</h3>
        </div>
    </div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Transaction</th>
                    <th>Order</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $tx)
                    <tr>
                        <td class="fw-semibold">{{ $tx->tx_code }}</td>
                        <td>{{ $tx->order_code }}</td>
                        <td>{{ $tx->method }}</td>
                        <td class="fw-semibold">₱{{ number_format($tx->amount, 2) }}</td>
                        <td><span class="badge bg-{{ $tx->status === 'Paid' ? 'success' : 'warning' }}-subtle text-{{ $tx->status === 'Paid' ? 'success' : 'warning' }}">{{ $tx->status }}</span></td>
                        <td class="text-muted small">{{ $tx->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
