@extends('layouts.customer')

@section('title', 'AquaGo — My Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">My Orders</h2>
        <p class="text-muted small mb-0">View and track your water orders</p>
    </div>
    <a href="{{ route('customer.order') }}" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> New Order
    </a>
</div>

<!-- Filter Nav Pills (Figma Page 5) -->
<div class="filter-pills">
    <a href="{{ route('customer.orders', ['status' => 'all']) }}" class="filter-pill {{ $filter === 'all' ? 'active' : '' }}">All</a>
    <a href="{{ route('customer.orders', ['status' => 'ongoing']) }}" class="filter-pill {{ $filter === 'ongoing' ? 'active' : '' }}">Ongoing</a>
    <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="filter-pill {{ $filter === 'delivered' ? 'active' : '' }}">Delivered</a>
    <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="filter-pill {{ $filter === 'cancelled' ? 'active' : '' }}">Cancelled</a>
</div>

<!-- Orders Table Card (Figma Page 5) -->
<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Station</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    @php
                        $badgeColor = match($order->status) {
                            'On the way' => 'success',
                            'Delivered' => 'secondary',
                            'Cancelled' => 'danger',
                            'Processing' => 'primary',
                            default => 'warning',
                        };
                    @endphp
                    <tr>
                        <td class="fw-bold text-dark">{{ $order->order_code }}</td>
                        <td>{{ $order->station->name ?? 'Station' }}</td>
                        <td>{{ $order->items->map(fn($i) => "{$i->quantity}× {$i->product_name}")->implode(', ') }}</td>
                        <td class="fw-semibold">₱{{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }} border border-{{ $badgeColor }}-subtle px-2 py-1 rounded-pill" style="font-size: 11px;">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="text-muted small">{{ $order->created_at->format('M d, Y - h:i A') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                @if (in_array($order->status, ['Pending', 'Processing', 'On the way']))
                                    <a href="{{ route('customer.tracking', ['order_id' => $order->id]) }}" class="btn btn-primary btn-sm px-3 rounded-pill fw-semibold" style="font-size: 12px;">
                                        Track Order
                                    </a>
                                    @if (in_array($order->status, ['Pending', 'Processing']))
                                        <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-pill" style="font-size: 12px;">Cancel</button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('customer.order', ['station_id' => $order->station_id]) }}" class="btn btn-outline-primary btn-sm px-3 rounded-pill fw-semibold" style="font-size: 12px;">
                                        Reorder
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No orders found in this category.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
