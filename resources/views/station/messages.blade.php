@extends('layouts.station')

@section('title', 'AquaGo — Seller Messages')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Messages</h2>
    <p class="text-muted small mb-0">Chat with customers and AquaGo support.</p>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="row g-0">
        <div class="col-md-4 border-end bg-white">
            <div class="p-3 border-bottom fw-semibold small text-muted">Customers</div>
            <div class="list-group list-group-flush">
                @forelse ($customers as $cust)
                    <a href="{{ route('station.messages', ['customer_id' => $cust->id]) }}" class="list-group-item list-group-item-action py-3 px-3 border-0 {{ $activeCustomer && $activeCustomer->id === $cust->id ? 'active bg-success-subtle text-dark fw-semibold' : '' }}">
                        <h6 class="fw-bold mb-0 small">{{ $cust->name }}</h6>
                        <small class="text-muted">{{ $cust->email }}</small>
                    </a>
                @empty
                    <div class="p-3 text-muted small">No customer threads yet.</div>
                @endforelse
            </div>
        </div>
        <div class="col-md-8 d-flex flex-column bg-light" style="min-height: 480px;">
            @if ($activeCustomer)
                <div class="p-3 bg-white border-bottom d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                        {{ strtoupper(substr($activeCustomer->name, 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">{{ $activeCustomer->name }}</h6>
                        <small class="text-muted">{{ $activeCustomer->location ?? 'Customer' }}</small>
                    </div>
                </div>
                <div class="flex-grow-1 p-3 overflow-auto" style="max-height: 360px;">
                    @forelse ($messages as $msg)
                        <div class="mb-3 {{ $msg->sender_id === Auth::id() ? 'text-end' : 'text-start' }}">
                            <div class="{{ $msg->sender_id === Auth::id() ? 'bg-primary text-white' : 'bg-white text-dark' }} p-3 rounded-4 shadow-sm d-inline-block text-start" style="max-width: 75%;">
                                <p class="mb-1 small">{{ $msg->body }}</p>
                                <small class="{{ $msg->sender_id === Auth::id() ? 'text-white-50' : 'text-muted' }}" style="font-size: 10px;">{{ $msg->created_at->format('h:i A') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted small mt-5">No messages yet.</div>
                    @endforelse
                </div>
                <form action="{{ route('station.messages.send') }}" method="POST" class="p-3 bg-white border-top mt-auto">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $activeCustomer->id }}">
                    <div class="input-group">
                        <input type="text" name="body" class="form-control" placeholder="Type a message..." required>
                        <button class="btn btn-primary px-4" type="submit">Send</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
