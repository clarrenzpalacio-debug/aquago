@extends('layouts.app')

@section('body')
@php
    $currentUser = Auth::user();
    $initials = $currentUser ? strtoupper(substr($currentUser->name, 0, 2)) : 'AD';
@endphp
<div class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <span class="me-2 fs-4">💧</span> AquaGo 
        <span class="badge fs-6 ms-2 text-white px-2 py-1 rounded-pill" style="background-color: #6b4fd1; font-size: 11px !important;">Admin</span>
    </a>
    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
            <i class="bi bi-people"></i> <span>Users</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.stations') ? 'active' : '' }}" href="{{ route('admin.stations') }}">
            <i class="bi bi-shop-window"></i> <span>Water Stations</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.orders') ? 'active' : '' }}" href="{{ route('admin.orders') }}">
            <i class="bi bi-box-seam"></i> <span>Orders</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
            <i class="bi bi-bar-chart-line"></i> <span>Reports</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.transactions') ? 'active' : '' }}" href="{{ route('admin.transactions') }}">
            <i class="bi bi-credit-card"></i> <span>Transactions</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.messages') ? 'active' : '' }}" href="{{ route('admin.messages') }}">
            <i class="bi bi-chat-dots"></i> <span>Messages & Support</span>
        </a>
        <a class="nav-link {{ request()->routeIs('admin.settings') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
            <i class="bi bi-sliders"></i> <span>Settings</span>
        </a>
    </nav>
    
    <div class="sidebar-profile">
        <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold me-2 flex-shrink-0 shadow-sm" style="width: 38px; height: 38px; background-color: #6b4fd1;">{{ $initials }}</div>
            <div class="overflow-hidden">
                <div class="fw-bold small text-truncate">{{ $currentUser->name ?? 'System Admin' }}</div>
                <div class="text-muted text-truncate" style="font-size: 11px;">Super Admin</div>
            </div>
        </div>
        <a href="{{ route('admin.account') }}" class="btn btn-outline-primary btn-sm w-100 rounded-3 fw-medium">View Admin Account</a>
    </div>
</div>

<div class="topbar">
    <button class="btn btn-light d-lg-none me-3 p-2 border" onclick="toggleSidebar()" type="button" aria-label="Toggle Navigation">
        <i class="bi bi-list fs-5"></i>
    </button>
    <form action="{{ route('admin.users') }}" method="GET" class="search-box flex-grow-1 me-4">
        <div class="input-group" style="max-width: 440px;">
            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" name="search" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Search users by name or email...">
        </div>
    </form>
    <div class="d-flex align-items-center">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold me-2 shadow-sm" style="width: 34px; height: 34px; background-color: #6b4fd1; font-size: 13px;">{{ $initials }}</div>
                <span class="fw-medium small d-none d-sm-inline">{{ $currentUser->name ?? 'Administrator' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                <li><a class="dropdown-item" href="{{ route('admin.settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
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
