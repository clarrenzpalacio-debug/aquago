@extends('layouts.admin')

@section('title', 'AquaGo — Manage Water Stations')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Water Stations</h2>
        <p class="text-muted small mb-0">Monitor station availability, approvals, and service performance.</p>
    </div>
    <button class="btn btn-sm text-white rounded-pill px-3 fw-semibold" style="background-color: #6b4fd1;" data-bs-toggle="modal" data-bs-target="#addStationModal">
        + Add Station
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Total Stations</small><h4 class="fw-bold mb-0 mt-1">{{ $totalStations }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Open Now</small><h4 class="fw-bold text-success mb-0 mt-1">{{ $openStations }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Pending Approval</small><h4 class="fw-bold text-warning mb-0 mt-1">{{ $pendingStations }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Offline</small><h4 class="fw-bold text-danger mb-0 mt-1">{{ $offlineStations }}</h4></div></div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Station</th>
                    <th>Owner</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Orders</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stations as $station)
                    <tr>
                        <td class="fw-semibold text-dark">{{ $station->name }}</td>
                        <td>{{ $station->owner_name }}</td>
                        <td>{{ $station->location }}</td>
                        <td>
                            <span class="badge bg-{{ $station->is_approved ? 'success' : 'warning' }}-subtle text-{{ $station->is_approved ? 'success' : 'warning' }}">
                                {{ $station->is_approved ? $station->status : 'Pending Approval' }}
                            </span>
                        </td>
                        <td>{{ $station->orders_count }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                @if (!$station->is_approved)
                                    <form action="{{ route('admin.stations.approve', $station) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Approve</button>
                                    </form>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                    onclick="openEditStation({{ $station->id }}, '{{ addslashes($station->name) }}', '{{ addslashes($station->owner_name) }}', '{{ addslashes($station->location) }}', '{{ $station->status }}', {{ $station->is_approved ? 1 : 0 }})">
                                    Edit
                                </button>
                                <form action="{{ route('admin.stations.destroy', $station) }}" method="POST" onsubmit="return confirm('Delete this station?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No stations found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Station Modal -->
<div class="modal fade" id="addStationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Add Water Station</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.stations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label class="form-label small fw-semibold">Station Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Owner Name</label><input type="text" name="owner_name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="Open">Open</option>
                            <option value="Pending">Pending</option>
                            <option value="Offline">Offline</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Add Station</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Station Modal -->
<div class="modal fade" id="editStationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Edit Water Station</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editStationForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3"><label class="form-label small fw-semibold">Station Name</label><input type="text" name="name" id="editStName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Owner Name</label><input type="text" name="owner_name" id="editStOwner" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" id="editStLoc" class="form-control" required></div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" id="editStStatus" class="form-select">
                                <option value="Open">Open</option>
                                <option value="Closing Soon">Closing Soon</option>
                                <option value="Offline">Offline</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Approved</label>
                            <select name="is_approved" id="editStApproved" class="form-select">
                                <option value="1">Approved</option>
                                <option value="0">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Update Station</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditStation(id, name, owner, loc, status, approved) {
        document.getElementById('editStationForm').action = `/admin/stations/${id}`;
        document.getElementById('editStName').value = name;
        document.getElementById('editStOwner').value = owner;
        document.getElementById('editStLoc').value = loc;
        document.getElementById('editStStatus').value = status;
        document.getElementById('editStApproved').value = approved;
        new bootstrap.Modal(document.getElementById('editStationModal')).show();
    }
</script>
@endsection
