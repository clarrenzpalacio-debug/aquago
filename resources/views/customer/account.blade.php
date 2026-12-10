@extends('layouts.customer')

@section('title', 'AquaGo — Customer Account Settings')

@section('content')
@php
    $activeTab = request('tab', 'personal');
@endphp
<div class="mb-4">
    <a href="{{ route('customer.discover') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center mb-2">
        <i class="bi bi-chevron-left me-1"></i> Back
    </a>
    <h2 class="fw-bold text-dark mb-1">Account Settings</h2>
    <p class="text-muted small mb-0">Manage your identity, contact details, and delivery addresses.</p>
</div>

<div class="row g-4">
    <!-- Left Column: Profile Card + Nav Menu (Figma Page 9) -->
    <div class="col-lg-5">
        <div class="card p-4 border-0 shadow-sm rounded-4 mb-3 bg-white">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm flex-shrink-0" style="width: 54px; height: 54px; background: linear-gradient(135deg, #2851e4, #60a5fa); font-size: 22px;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h5 class="fw-bold text-dark mb-0">{{ $user->name }}</h5>
                    <div class="text-muted small">{{ $user->email }}</div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-primary btn-sm rounded-pill flex-grow-1 fw-medium" type="button" onclick="switchAccountTab('personal')">Edit Profile</button>
                <button class="btn btn-primary btn-sm rounded-pill flex-grow-1 fw-medium" type="button" onclick="switchAccountTab('password')">Change Password</button>
            </div>
        </div>

        <div class="card p-2 border-0 shadow-sm rounded-4 bg-white">
            <div class="p-2 fw-bold text-dark small">Account Settings</div>
            <a href="javascript:void(0)" class="account-nav-item {{ $activeTab === 'personal' ? 'active' : '' }}" id="tab-btn-personal" onclick="switchAccountTab('personal')">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-person text-primary"></i>
                    <span>Personal Information</span>
                </div>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="javascript:void(0)" class="account-nav-item {{ $activeTab === 'addresses' ? 'active' : '' }}" id="tab-btn-addresses" onclick="switchAccountTab('addresses')">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-geo-alt text-primary"></i>
                    <span>Delivery Addresses</span>
                </div>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="javascript:void(0)" class="account-nav-item {{ $activeTab === 'notifications' ? 'active' : '' }}" id="tab-btn-notifications" onclick="switchAccountTab('notifications')">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-bell text-primary"></i>
                    <span>Notifications</span>
                </div>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
            <a href="javascript:void(0)" class="account-nav-item {{ $activeTab === 'help' ? 'active' : '' }}" id="tab-btn-help" onclick="switchAccountTab('help')">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-question-circle text-primary"></i>
                    <span>Help & Support</span>
                </div>
                <i class="bi bi-chevron-right text-muted small"></i>
            </a>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-lg-7">
        <!-- 1. PERSONAL INFORMATION -->
        <div id="panel-personal" class="account-panel" style="{{ $activeTab !== 'personal' ? 'display:none;' : '' }}">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <h6 class="fw-bold text-dark mb-3">Personal Information</h6>
                <form action="{{ route('customer.account.profile') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Phone Number</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Date of Birth</label>
                        <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', optional($user->date_of_birth)->format('Y-m-d')) }}">
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill fw-semibold shadow-sm">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>

        <!-- 1B. CHANGE PASSWORD -->
        <div id="panel-password" class="account-panel" style="display: none;">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <h6 class="fw-bold text-dark mb-3">Change Password</h6>
                <form action="{{ route('customer.account.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">New Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm px-4 rounded-pill fw-semibold shadow-sm">
                        Update Password
                    </button>
                </form>
            </div>
        </div>

        <!-- 2. DELIVERY ADDRESSES -->
        <div id="panel-addresses" class="account-panel" style="{{ $activeTab !== 'addresses' ? 'display:none;' : '' }}">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Delivery Addresses</h6>
                        <small class="text-muted">Manage locations where water containers will be delivered</small>
                    </div>
                    <button class="btn btn-primary btn-sm rounded-pill fw-semibold px-3" type="button" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                        <i class="bi bi-plus-lg me-1"></i> Add Address
                    </button>
                </div>

                @forelse ($addresses as $addr)
                    <div class="p-3 bg-light rounded-3 d-flex justify-content-between align-items-center mb-3 border">
                        <div class="d-flex align-items-center gap-3">
                            <span class="badge bg-{{ $addr->label === 'Home' ? 'primary' : 'secondary' }} text-white rounded-pill px-3 py-1">{{ $addr->label }}</span>
                            <div>
                                <div class="small text-dark fw-bold">{{ $addr->recipient_name }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $addr->address }}</div>
                                <div class="text-muted" style="font-size: 11px;"><i class="bi bi-telephone me-1"></i> {{ $addr->phone }}</div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-link text-primary text-decoration-none p-0 fw-semibold" type="button" onclick="openEditAddress({{ $addr->id }}, '{{ addslashes($addr->label) }}', '{{ addslashes($addr->recipient_name) }}', '{{ addslashes($addr->address) }}', '{{ addslashes($addr->phone) }}')">Edit</button>
                            <form action="{{ route('customer.addresses.destroy', $addr) }}" method="POST" onsubmit="return confirm('Delete this address?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold">Delete</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">No delivery addresses saved yet.</p>
                @endforelse
            </div>
        </div>

        <!-- 3. NOTIFICATIONS -->
        <div id="panel-notifications" class="account-panel" style="{{ $activeTab !== 'notifications' ? 'display:none;' : '' }}">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <h6 class="fw-bold text-dark mb-1">Notification Preferences</h6>
                <p class="text-muted small mb-3">Choose how and when AquaGo notifies you about your water orders.</p>
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3 border-bottom">
                        <div>
                            <div class="fw-semibold text-dark small">Order Status Updates</div>
                            <small class="text-muted">Receive live notifications when water is out for delivery or arrived</small>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" checked>
                        </div>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                        <div>
                            <div class="fw-semibold text-dark small">Rider Live Tracking Alerts</div>
                            <small class="text-muted">Alert me when the delivery truck is 2 stops away from my house</small>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" checked>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. HELP & SUPPORT -->
        <div id="panel-help" class="account-panel" style="{{ $activeTab !== 'help' ? 'display:none;' : '' }}">
            <div class="card p-4 border-0 shadow-sm rounded-4 bg-white">
                <h6 class="fw-bold text-dark mb-1">Help & Support</h6>
                <p class="text-muted small mb-3">Need assistance with your water order, delivery, or account?</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <div class="fs-3 text-primary mb-1">💬</div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Chat with Support</h6>
                            <a href="{{ route('customer.messages') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 mt-2" style="font-size: 12px;">Open Chat</a>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-light rounded-3 text-center border h-100">
                            <div class="fs-3 text-success mb-1">📞</div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 13px;">Emergency Hotline</h6>
                            <a href="tel:+639123456789" class="btn btn-outline-success btn-sm rounded-pill px-3 mt-2" style="font-size: 12px;">Call Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add New Address -->
<div class="modal fade" id="addAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Add New Delivery Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('customer.addresses.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Address Label</label>
                        <select name="label" class="form-select">
                            <option value="Home">Home</option>
                            <option value="Office">Office</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Recipient Name</label>
                        <input type="text" name="recipient_name" class="form-control" value="{{ $user->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Full Address</label>
                        <textarea name="address" class="form-control" rows="2" placeholder="Block, Street, Barangay, City" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Contact Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ $user->phone ?? '+63 912 345 6789' }}" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Save Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal: Edit Address -->
<div class="modal fade" id="editAddressModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Edit Delivery Address</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editAddressForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Address Label</label>
                        <select name="label" id="editAddrLabel" class="form-select">
                            <option value="Home">Home</option>
                            <option value="Office">Office</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Recipient Name</label>
                        <input type="text" name="recipient_name" id="editAddrName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Full Address</label>
                        <textarea name="address" id="editAddrFull" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted fw-semibold">Contact Phone</label>
                        <input type="text" name="phone" id="editAddrPhone" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Update Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function switchAccountTab(tabKey) {
        document.querySelectorAll('.account-panel').forEach(p => p.style.display = 'none');
        document.querySelectorAll('.account-nav-item').forEach(n => n.classList.remove('active'));

        const targetPanel = document.getElementById(`panel-${tabKey}`);
        if (targetPanel) targetPanel.style.display = 'block';

        const targetBtn = document.getElementById(`tab-btn-${tabKey}`);
        if (targetBtn) targetBtn.classList.add('active');
    }

    function openEditAddress(id, label, name, address, phone) {
        const form = document.getElementById('editAddressForm');
        form.action = `/customer/account/addresses/${id}`;
        document.getElementById('editAddrLabel').value = label;
        document.getElementById('editAddrName').value = name;
        document.getElementById('editAddrFull').value = address;
        document.getElementById('editAddrPhone').value = phone;
        new bootstrap.Modal(document.getElementById('editAddressModal')).show();
    }
</script>
@endsection
