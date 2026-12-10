@extends('layouts.app')

@section('body')
@php
    $currentUser = Auth::user();
    $initial = $currentUser ? strtoupper(substr($currentUser->name, 0, 1)) : 'P';
@endphp
<div class="sidebar">
    <a href="{{ route('customer.discover') }}" class="brand">
        <span class="me-2 fs-4">💧</span> AquaGo
    </a>
    
    <nav class="nav flex-column sidebar-nav">
        <a class="nav-link {{ request()->routeIs('customer.discover') ? 'active' : '' }}" href="{{ route('customer.discover') }}">
            <i class="bi bi-house-door"></i> <span>Home</span>
        </a>
        <a class="nav-link {{ request()->routeIs('customer.orders') ? 'active' : '' }}" href="{{ route('customer.orders') }}">
            <i class="bi bi-cart3"></i> <span>My Orders</span>
        </a>
        <a class="nav-link {{ request()->routeIs('customer.tracking') ? 'active' : '' }}" href="{{ route('customer.tracking') }}">
            <i class="bi bi-geo-alt-fill"></i> <span>Track Delivery</span>
            <span class="badge bg-primary text-white rounded-pill ms-auto px-2 py-1" style="font-size: 10px;">Live</span>
        </a>
        <a class="nav-link {{ request()->routeIs('customer.saved') ? 'active' : '' }}" href="{{ route('customer.saved') }}">
            <i class="bi bi-heart"></i> <span>Saved Stations</span>
        </a>
        <a class="nav-link {{ request()->routeIs('customer.messages') ? 'active' : '' }}" href="{{ route('customer.messages') }}">
            <i class="bi bi-chat-dots"></i> <span>Messages</span>
        </a>
    </nav>
    
    <div class="sidebar-profile">
        <div class="d-flex align-items-center mb-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold me-3 shadow-sm flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #2851e4, #537bf7);">
                {{ $initial }}
            </div>
            <div class="overflow-hidden">
                <div class="fw-semibold text-dark text-truncate" style="font-size: 13px;">{{ $currentUser->name ?? 'Customer' }}</div>
                <div class="text-muted text-truncate" style="font-size: 11px;">Customer • {{ $currentUser->location ?? 'Surigao City' }}</div>
            </div>
        </div>
        <a href="{{ route('customer.account') }}" class="btn btn-outline-primary btn-sm w-100 rounded-3 fw-medium">View Account</a>
    </div>
</div>

<div class="topbar">
    <button class="btn btn-light d-lg-none me-3 p-2 border" onclick="toggleSidebar()" type="button" aria-label="Toggle Navigation">
        <i class="bi bi-list fs-5"></i>
    </button>

    <form action="{{ route('customer.discover') }}" method="GET" class="search-box flex-grow-1 me-3">
        <div class="input-group" style="max-width: 440px;">
            <span class="input-group-text bg-white border-end-0 text-muted rounded-start-pill ps-3">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0 rounded-end-pill py-2" placeholder="Search water refilling stations...">
        </div>
    </form>

    <div class="location-box d-none d-md-flex align-items-center bg-light border px-3 py-2 rounded-pill me-3 text-secondary" style="font-size: 13px;">
        <i class="bi bi-geo-alt-fill text-primary me-2"></i>
        <span class="fw-medium text-dark text-truncate" style="max-width: 170px;">{{ $currentUser->location ?? 'Canlanipa, Surigao City' }}</span>
    </div>

    <div class="dropdown me-2">
        <button class="btn btn-light border-0 rounded-circle position-relative p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-bell text-secondary"></i>
            <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2 p-2" style="width: 280px;">
            <li class="px-2 py-1 fw-bold small text-dark border-bottom mb-2">Notifications</li>
            <li>
                <a class="dropdown-item rounded-2 py-2 small" href="{{ route('customer.tracking') }}">
                    <div class="fw-semibold text-primary">🚚 Out for delivery</div>
                    <div class="text-muted" style="font-size: 11px;">Track your active water delivery in real time.</div>
                </a>
            </li>
        </ul>
    </div>

    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-semibold me-2 shadow-sm" style="width: 34px; height: 34px; background: #2851e4; font-size: 13px;">
                {{ $initial }}
            </div>
            <span class="fw-medium small me-1 d-none d-sm-inline">{{ explode(' ', $currentUser->name ?? 'Customer')[0] }}</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
            <li><a class="dropdown-item" href="{{ route('customer.account') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
            <li><a class="dropdown-item" href="{{ route('customer.orders') }}"><i class="bi bi-bag me-2"></i>Orders</a></li>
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

<main class="main-content">
    @include('partials.alerts')
    @yield('content')
</main>
@endsection
