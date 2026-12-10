@extends('layouts.app')

@section('body')
@php
    $currentUser = Auth::user();
    $stationModel = $currentUser?->station;
    $stationName = $stationModel?->name ?? 'Water Station';
    $initials = strtoupper(substr($stationName, 0, 2));
@endphp
<div class="sidebar">
    <a href="{{ route('station.dashboard') }}" class="brand">
        <span class="me-2 fs-4">💧</span> AquaGo 
        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6 ms-2 px-2 py-1 rounded-pill" style="font-size: 11px !important;">Station</span>
    </a>
    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link {{ request()->routeIs('station.dashboard') ? 'active' : '' }}" href="{{ route('station.dashboard') }}">
            <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.orders') ? 'active' : '' }}" href="{{ route('station.orders') }}">
            <i class="bi bi-box-seam"></i> <span>Orders</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.products') ? 'active' : '' }}" href="{{ route('station.products') }}">
            <i class="bi bi-droplet"></i> <span>Products</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.profile') ? 'active' : '' }}" href="{{ route('station.profile') }}">
            <i class="bi bi-shop"></i> <span>Store Profile</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.earnings') ? 'active' : '' }}" href="{{ route('station.earnings') }}">
            <i class="bi bi-wallet2"></i> <span>Earnings</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.messages') ? 'active' : '' }}" href="{{ route('station.messages') }}">
            <i class="bi bi-chat-dots"></i> <span>Messages</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.notifications') ? 'active' : '' }}" href="{{ route('station.notifications') }}">
            <i class="bi bi-bell"></i> <span>Notifications</span>
        </a>
        <a class="nav-link {{ request()->routeIs('station.settings') ? 'active' : '' }}" href="{{ route('station.settings') }}">
            <i class="bi bi-gear"></i> <span>Settings</span>
        </a>
    </nav>
    
    <div class="sidebar-profile">
        <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold me-2 flex-shrink-0 shadow-sm" style="width: 38px; height: 38px;">{{ $initials }}</div>
            <div class="overflow-hidden">
                <div class="fw-bold small text-truncate">{{ $stationName }}</div>
                <div class="text-muted text-truncate" style="font-size: 11px;">{{ $currentUser->name ?? 'Station Partner' }}</div>
            </div>
        </div>
        <a href="{{ route('station.account') }}" class="btn btn-outline-success btn-sm w-100 rounded-3 fw-medium">View Station Account</a>
    </div>
</div>

<div class="topbar">
    <button class="btn btn-light d-lg-none me-3 p-2 border" onclick="toggleSidebar()" type="button" aria-label="Toggle Navigation">
        <i class="bi bi-list fs-5"></i>
    </button>
    <div class="search-box flex-grow-1 me-4">
        <div class="input-group" style="max-width: 440px;">
            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Search orders, products, customers...">
        </div>
    </div>
    <div class="d-flex align-items-center">
        <a href="{{ route('station.notifications') }}" class="btn btn-light rounded-circle position-relative me-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
            <i class="bi bi-bell text-secondary"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
        </a>
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold me-2 shadow-sm" style="width: 34px; height: 34px; font-size: 13px;">{{ $initials }}</div>
                <span class="fw-medium small d-none d-sm-inline">{{ $stationName }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                <li><a class="dropdown-item" href="{{ route('station.profile') }}"><i class="bi bi-shop me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('station.settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Log Out</button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>

<main class="main-content">
    @include('partials.alerts')
    @yield('content')
</main>
@endsection
