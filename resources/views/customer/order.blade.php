@extends('layouts.customer')

@section('title', 'AquaGo — Place Order')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2 small">
            <li class="breadcrumb-item"><a href="{{ route('customer.discover') }}" class="text-decoration-none text-muted">Stations</a></li>
            <li class="breadcrumb-item active text-primary fw-semibold" aria-current="page">Place Order</li>
        </ol>
    </nav>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h2 class="fw-bold text-dark mb-1">Order from {{ $station->name ?? 'Water Station' }}</h2>
            <p class="text-muted small mb-0">{{ $station->location ?? 'Surigao City' }} • {{ $station->business_hours ?? '8:00 AM - 8:00 PM' }}</p>
        </div>
        @if ($stations->count() > 1)
            <form action="{{ route('customer.order') }}" method="GET" class="d-flex align-items-center gap-2">
                <select name="station_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($stations as $st)
                        <option value="{{ $st->id }}" {{ $station && $station->id === $st->id ? 'selected' : '' }}>{{ $st->name }}</option>
                    @endforeach
                </select>
            </form>
        @endif
    </div>
</div>

@if ($station)
<form action="{{ route('customer.order.store') }}" method="POST">
    @csrf
    <input type="hidden" name="station_id" value="{{ $station->id }}">

    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Station Quick Banner -->
            <div class="card border-0 shadow-sm p-3 rounded-4 mb-4 bg-white">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px; font-size: 24px;">
                            🏪
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $station->name }} <span class="badge bg-success-subtle text-success ms-1" style="font-size: 11px;">{{ $station->status }}</span></h6>
                            <span class="text-muted small">★ {{ number_format($station->rating, 1) }} • {{ $station->location }}</span>
                        </div>
                    </div>
                    <a href="{{ route('customer.messages', ['station_id' => $station->id]) }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-chat-dots me-1"></i> Chat with us
                    </a>
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark">1. Choose your water</h5>
                <div class="list-group list-group-flush">
                    @forelse ($products as $index => $product)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 {{ !$loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <h6 class="fw-bold mb-1 text-dark">{{ $product->name }}</h6>
                                <small class="text-muted">₱{{ number_format($product->price, 2) }} per refill • {{ $product->description ?? 'Purified water' }} ({{ $product->stock }} available)</small>
                            </div>
                            <div class="input-group" style="width: 130px;">
                                <button class="btn btn-outline-secondary btn-sm" type="button" onclick="adjustProductQty({{ $product->id }}, -1)">-</button>
                                <input type="number" name="quantities[{{ $product->id }}]" id="qty-{{ $product->id }}" class="form-control text-center form-control-sm fw-bold product-qty-input" data-price="{{ $product->price }}" data-name="{{ $product->name }}" value="{{ $index === 0 ? 1 : 0 }}" min="0" readonly>
                                <button class="btn btn-outline-secondary btn-sm" type="button" onclick="adjustProductQty({{ $product->id }}, 1)">+</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted small mb-0">No active products available for this station.</p>
                    @endforelse
                </div>
            </div>

            <div class="card border-0 shadow-sm p-4 rounded-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark">2. Delivery details</h5>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Select Delivery Address</label>
                    <select name="delivery_address" class="form-select" required>
                        @forelse ($addresses as $addr)
                            <option value="{{ $addr->address }}">{{ $addr->label }} — {{ $addr->address }}</option>
                        @empty
                            <option value="{{ Auth::user()->location ?? 'Surigao City' }}">{{ Auth::user()->location ?? 'Surigao City' }}</option>
                        @endforelse
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted">Delivery instructions (optional)</label>
                    <input type="text" name="delivery_notes" class="form-control form-control-sm" placeholder="e.g. Please call when you arrive.">
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4 rounded-4 bg-white sticky-top" style="top: 96px;">
                <h5 class="fw-bold mb-3 text-dark">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted" id="summary-items-label">Selected items</span>
                    <span class="fw-semibold text-dark" id="summary-subtotal">₱0.00</span>
                </div>
                <div class="d-flex justify-content-between mb-2 small">
                    <span class="text-muted">Delivery Fee</span>
                    <span class="fw-semibold text-dark">₱20.00</span>
                </div>
                <hr class="my-3">
                <div class="d-flex justify-content-between mb-4 align-items-baseline">
                    <span class="fw-bold text-dark">Total Amount</span>
                    <span class="text-primary fs-4 fw-bold" id="summary-total">₱0.00</span>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Payment Method</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="Cash on delivery">Cash on delivery (COD)</option>
                        <option value="GCash">GCash</option>
                        <option value="Maya">Maya</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3 shadow-sm">
                    Place Order <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>
</form>
@endif
@endsection

@section('scripts')
<script>
    function adjustProductQty(productId, delta) {
        const input = document.getElementById(`qty-${productId}`);
        if (!input) return;
        input.value = Math.max(0, (parseInt(input.value, 10) || 0) + delta);
        recalcOrderSummary();
    }

    function recalcOrderSummary() {
        const inputs = document.querySelectorAll('.product-qty-input');
        let subtotal = 0;
        let totalQty = 0;
        let labels = [];

        inputs.forEach(input => {
            const qty = parseInt(input.value, 10) || 0;
            const price = parseFloat(input.dataset.price) || 0;
            if (qty > 0) {
                subtotal += qty * price;
                totalQty += qty;
                labels.push(`${qty}× ${input.dataset.name}`);
            }
        });

        const deliveryFee = totalQty > 0 ? 20 : 0;
        const total = subtotal + deliveryFee;

        document.getElementById('summary-items-label').innerText = labels.length ? labels.join(', ') : 'No items selected';
        document.getElementById('summary-subtotal').innerText = `₱${subtotal.toFixed(2)}`;
        document.getElementById('summary-total').innerText = `₱${total.toFixed(2)}`;
    }

    document.addEventListener('DOMContentLoaded', recalcOrderSummary);
</script>
@endsection
