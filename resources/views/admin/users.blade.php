@extends('layouts.admin')

@section('title', 'AquaGo — Manage Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-dark mb-1">Users</h2>
        <p class="text-muted small mb-0">Manage customer, station, and administrator accounts across AquaGo.</p>
    </div>
    <button class="btn btn-sm text-white rounded-pill px-3 fw-semibold" style="background-color: #6b4fd1;" data-bs-toggle="modal" data-bs-target="#addUserModal">
        + Add User
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Total Users</small><h4 class="fw-bold mb-0 mt-1">{{ $totalUsers }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Active</small><h4 class="fw-bold text-success mb-0 mt-1">{{ $activeUsers }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">New This Month</small><h4 class="fw-bold text-primary mb-0 mt-1">{{ $newThisMonth }}</h4></div></div>
    <div class="col-md-3"><div class="card p-3"><small class="text-muted">Suspended</small><h4 class="fw-bold text-danger mb-0 mt-1">{{ $suspendedUsers }}</h4></div></div>
</div>

<div class="table-card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Location</th>
                    <th>Joined</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary text-capitalize">{{ $user->role }}</span></td>
                        <td>{{ $user->location ?? 'Surigao City' }}</td>
                        <td class="text-muted small">{{ $user->created_at->format('M d, Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $user->status === 'Active' ? 'success' : 'danger' }}-subtle text-{{ $user->status === 'Active' ? 'success' : 'danger' }}">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                    onclick="openEditUser({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ addslashes($user->email) }}', '{{ $user->role }}', '{{ $user->status }}', '{{ addslashes($user->location ?? '') }}')">
                                    Edit
                                </button>
                                @if ($user->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Delete</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Add New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="mb-3"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="name" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role</label>
                            <select name="role" class="form-select">
                                <option value="customer">Customer</option>
                                <option value="station">Station</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-6"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" class="form-control" value="Surigao City"></div>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Create User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="name" id="editUserName" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Email</label><input type="email" name="email" id="editUserEmail" class="form-control" required></div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Role</label>
                            <select name="role" id="editUserRole" class="form-select">
                                <option value="customer">Customer</option>
                                <option value="station">Station</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Status</label>
                            <select name="status" id="editUserStatus" class="form-select">
                                <option value="Active">Active</option>
                                <option value="Suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3"><label class="form-label small fw-semibold">Location</label><input type="text" name="location" id="editUserLocation" class="form-control"></div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openEditUser(id, name, email, role, status, location) {
        document.getElementById('editUserForm').action = `/admin/users/${id}`;
        document.getElementById('editUserName').value = name;
        document.getElementById('editUserEmail').value = email;
        document.getElementById('editUserRole').value = role;
        document.getElementById('editUserStatus').value = status;
        document.getElementById('editUserLocation').value = location;
        new bootstrap.Modal(document.getElementById('editUserModal')).show();
    }
</script>
@endsection
