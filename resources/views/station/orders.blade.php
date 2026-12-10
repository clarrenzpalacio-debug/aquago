@extends('layouts.station')

@section('title', 'AquaGo — Station Orders')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h2 class="fw-bold text-dark mb-1">Orders</h2>
        <p class="text-muted small mb-0">View and manage customer orders for {{ $station->name }}.</p>
    </div>
    <div class="card border-0 shadow-sm rounded-4 px-4 py-2 bg-white">
        <div class="text-muted" style="font-size: 11px;">Station Revenue</div>
        <div class="fw-bold fs-5 text-dark">₱{{ number_format($totalRevenue, 2) }}</div>
    </div>
</div>

<div class="filter-pills">
    @foreach (['all' => 'All', 'Pending' => 'Pending', 'Processing' => 'Processing', 'On the way' => 'On Delivery', 'Delivered' => 'Delivered', 'Cancelled' => 'Canceled'] as $key => $label)
        <a href="{{ route('station.orders', ['status' => $key]) }}" class="filter-pill {{ $status === $key ? 'active' : '' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>
                            <div class="fw-bold">{{ $order->customer->name ?? 'Customer' }}</div>
                            <small class="text-muted">{{ $order->delivery_address }}</small>
                        </td>
                        <td>{{ $order->items->map(fn($i) => "{$i->quantity}× {$i->product_name}")->implode(', ') }}</td>
                        <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                        <td><span class="badge bg-primary-subtle text-primary rounded-pill">{{ $order->status }}</span></td>
                        <td class="text-muted small">{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <form action="{{ route('station.orders.status', $order) }}" method="POST" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 140px;">
                                    @foreach (['Pending', 'Processing', 'On the way', 'Delivered', 'Cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
