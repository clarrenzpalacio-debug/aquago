@extends('layouts.admin')

@section('title', 'AquaGo — Transactions')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Transactions</h2>
    <p class="text-muted small mb-0">Track payments, platform fees, refunds, and settlement activity.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Gross Volume</small><h4 class="fw-bold text-primary mb-0 mt-1">₱{{ number_format($grossVolume, 2) }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Platform Revenue (10%)</small><h4 class="fw-bold text-success mb-0 mt-1">₱{{ number_format($platformRevenue, 2) }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Refunds</small><h4 class="fw-bold text-danger mb-0 mt-1">₱{{ number_format($refunds, 2) }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Pending</small><h4 class="fw-bold text-warning mb-0 mt-1">₱{{ number_format($pendingPayouts, 2) }}</h4></div></div>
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
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
