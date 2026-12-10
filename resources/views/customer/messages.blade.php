@extends('layouts.customer')

@section('title', 'AquaGo — Messages')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Messages</h2>
    <p class="text-muted small mb-0">Direct chat with your water refill stations</p>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="row g-0">
        <!-- Chat List -->
        <div class="col-md-4 border-end bg-white">
            <div class="p-3 border-bottom fw-semibold small text-muted">Water Stations</div>
            <div class="list-group list-group-flush">
                @forelse ($stations as $station)
                    <a href="{{ route('customer.messages', ['station_id' => $station->id]) }}" class="list-group-item list-group-item-action py-3 px-3 border-0 {{ $activeStation && $activeStation->id === $station->id ? 'active border-start border-4 border-primary bg-primary-subtle' : '' }}">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0 shadow-sm" style="width: 42px; height: 42px;">
                                {{ strtoupper(substr($station->name, 0, 2)) }}
                            </div>
                            <div class="flex-grow-1 overflow-hidden">
                                <h6 class="fw-bold mb-0 text-truncate text-dark" style="font-size: 14px;">{{ $station->name }}</h6>
                                <p class="text-muted small mb-0 text-truncate" style="font-size: 12px;">{{ $station->location }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="p-3 text-muted small">No stations available for chat.</div>
                @endforelse
            </div>
        </div>

        <!-- Chat Conversation Area -->
        <div class="col-md-8 d-flex flex-column bg-light" style="min-height: 520px;">
            @if ($activeStation)
                <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 40px; height: 40px;">
                            {{ strtoupper(substr($activeStation->name, 0, 2)) }}
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">{{ $activeStation->name }}</h6>
                            <span class="text-success small" style="font-size: 12px;">
                                <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> {{ $activeStation->status }}
                            </span>
                        </div>
                    </div>
                    <a href="{{ route('customer.tracking') }}" class="btn btn-outline-primary btn-sm rounded-pill fw-semibold">
                        <i class="bi bi-geo-alt-fill me-1"></i> Live Tracking
                    </a>
                </div>

                <!-- Messages Stream -->
                <div class="flex-grow-1 p-4 overflow-auto" style="max-height: 400px;">
                    @forelse ($messages as $msg)
                        @if ($msg->sender_id === Auth::id())
                            <div class="mb-3 text-end">
                                <div class="bg-primary text-white p-3 rounded-4 shadow-sm d-inline-block text-start" style="max-width: 70%;">
                                    <p class="mb-1 small">{{ $msg->body }}</p>
                                    <small class="text-white-50" style="font-size: 10px;">{{ $msg->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        @else
                            <div class="mb-3 text-start">
                                <div class="bg-white p-3 rounded-4 shadow-sm d-inline-block" style="max-width: 70%;">
                                    <p class="mb-1 text-dark small">{{ $msg->body }}</p>
                                    <small class="text-muted" style="font-size: 10px;">{{ $msg->created_at->format('h:i A') }}</small>
                                </div>
                            </div>
                        @endif
                    @empty
                        <div class="text-center text-muted small mt-5">No messages yet. Say hello!</div>
                    @endforelse
                </div>

                <!-- Input Bar -->
                <form action="{{ route('customer.messages.send') }}" method="POST" class="p-3 bg-white border-top mt-auto">
                    @csrf
                    <input type="hidden" name="station_id" value="{{ $activeStation->id }}">
                    <div class="input-group">
                        <input type="text" name="body" class="form-control rounded-start-pill py-2 ps-3" placeholder="Write a message..." required>
                        <button class="btn btn-primary px-4 rounded-end-pill fw-semibold" type="submit">
                            <i class="bi bi-send-fill me-1"></i> Send
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
