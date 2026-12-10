@extends('layouts.admin')

@section('title', 'AquaGo — Reports')

@section('content')
<div class="mb-4">
    <h2 class="fw-bold text-dark mb-1">Reports</h2>
    <p class="text-muted small mb-0">Review platform issues, customer reports, and operational incidents.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Open Reports</small><h4 class="fw-bold text-danger mb-0 mt-1">{{ $openReports }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Under Review</small><h4 class="fw-bold text-warning mb-0 mt-1">{{ $underReview }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Resolved</small><h4 class="fw-bold text-success mb-0 mt-1">{{ $resolvedReports }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">This Month</small><h4 class="fw-bold text-primary mb-0 mt-1">{{ $thisMonth }}</h4></div></div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Report</th>
                    <th>Reported By</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td class="fw-semibold text-dark">{{ $report->title }}</td>
                        <td>{{ $report->reporter_name }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $report->category }}</span></td>
                        <td class="text-muted small">{{ $report->created_at->format('M d, Y') }}</td>
                        <td><span class="badge bg-{{ $report->status === 'Resolved' ? 'success' : 'warning' }}-subtle text-{{ $report->status === 'Resolved' ? 'success' : 'warning' }}">{{ $report->status }}</span></td>
                        <td>
                            <form action="{{ route('admin.reports.status', $report) }}" method="POST" class="d-flex gap-1">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm" style="width: 130px;">
                                    @foreach (['Open', 'Under Review', 'Resolved'] as $st)
                                        <option value="{{ $st }}" {{ $report->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No reports found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
