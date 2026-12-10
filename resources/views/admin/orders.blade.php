@extends('layouts.admin')

@section('title', 'AquaGo — Manage Orders')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Orders</h2>
    <p class="text-muted small mb-0">Review all customer orders and manage platform-wide order activity.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Total Orders</small><h4 class="fw-bold mb-0 mt-1">{{ $totalOrders }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Today</small><h4 class="fw-bold text-primary mb-0 mt-1">{{ $todayOrders }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">In Progress</small><h4 class="fw-bold text-warning mb-0 mt-1">{{ $inProgressOrders }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Completed</small><h4 class="fw-bold text-success mb-0 mt-1">{{ $completedOrders }}</h4></div></div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Station</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->order_code }}</td>
                        <td>{{ $order->customer->name ?? 'Customer' }}</td>
                        <td>{{ $order->station->name ?? 'Station' }}</td>
                        <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $order->status }}</span></td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="d-flex gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                        @foreach (['Pending', 'Processing', 'On the way', 'Delivered', 'Cancelled'] as $st)
                                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </form>
                                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Delete order?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
