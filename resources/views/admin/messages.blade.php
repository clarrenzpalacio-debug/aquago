@extends('layouts.admin')

@section('title', 'AquaGo — Messages & Support')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Messages & Support</h2>
    <p class="text-muted small mb-0">Respond to customer and seller concerns and monitor support conversations.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Open Conversations</small><h4 class="fw-bold text-primary mb-0 mt-1">{{ $openConversations }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Waiting for Reply</small><h4 class="fw-bold text-warning mb-0 mt-1">{{ $waitingReply }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Resolved</small><h4 class="fw-bold text-success mb-0 mt-1">{{ $resolvedToday }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Urgent</small><h4 class="fw-bold text-danger mb-0 mt-1">{{ $urgentCount }}</h4></div></div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Conversation</th>
                    <th>From</th>
                    <th>Topic</th>
                    <th>Last Message</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td class="fw-semibold">{{ $ticket->ticket_code }}</td>
                        <td>{{ $ticket->sender_name }}</td>
                        <td>{{ $ticket->topic }}</td>
                        <td class="text-muted small">{{ $ticket->last_message }}</td>
                        <td><span class="badge bg-{{ $ticket->status === 'Resolved' ? 'success' : 'warning' }}-subtle text-{{ $ticket->status === 'Resolved' ? 'success' : 'warning' }}">{{ $ticket->status }}</span></td>
                        <td>
                            <form action="{{ route('admin.messages.status', $ticket) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 120px;">
                                    @foreach (['Open', 'Waiting', 'Resolved'] as $st)
                                        <option value="{{ $st }}" {{ $ticket->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No support tickets.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
