@extends('layouts.app')

@section('title', 'Welcome to AquaGo - Choose your experience')

@section('styles')
<style>
    .intro-container {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .role-card {
        background: #fff;
        border-radius: 16px;
        padding: 32px;
        text-align: center;
        transition: transform 0.2s, box-shadow 0.2s;
        border: 1px solid #e1e8ed;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .role-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    }
    .role-icon {
        width: 64px;
        height: 64px;
        background: var(--aquago-bg);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        font-size: 24px;
        font-weight: 700;
        color: var(--aquago-primary);
    }
    .role-title {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 12px;
    }
    .role-description {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 24px;
        flex-grow: 1;
    }
    .navbar-intro {
        position: absolute;
        top: 0;
        width: 100%;
        padding: 24px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>
@endsection

@section('body')
<div class="intro-container">
    <div class="navbar-intro">
        <div class="brand m-0">💧 AquaGo</div>
        <div class="text-end">
            <div class="fw-medium small">Choose your experience</div>
            <div class="text-muted" style="font-size: 11px;">High-fidelity product preview</div>
        </div>
    </div>

    <div class="text-center mb-5">
        <h1 class="fw-bold mb-3">Welcome to AquaGo</h1>
        <p class="text-muted">Select a role to explore the platform.</p>
    </div>

    <div class="container" style="max-width: 1100px;">
        @include('partials.alerts')
        <div class="row g-4">
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="role-card">
                    <div class="role-icon">C</div>
                    <div class="role-title">Customer</div>
                    <div class="role-description">
                        Order clean water from nearby stations. Browse stations • Order • Track delivery
                    </div>
                    <a href="{{ route('customer.login') }}" class="btn btn-primary w-100">Explore Customer</a>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="role-card">
                    <div class="role-icon" style="color: #149463;">S</div>
                    <div class="role-title">Water Station</div>
                    <div class="role-description">
                        Register your shop and manage orders. Store profile • Products • Orders
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('station.login') }}" class="btn btn-success w-100" style="background-color: #149463; border-color: #149463;">Station Login</a>
                        <a href="{{ route('station.register.welcome') }}" class="btn btn-outline-success w-100 btn-sm">Register New Station</a>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4 mx-sm-auto mx-lg-0">
                <div class="role-card">
                    <div class="role-icon" style="color: #0a2957;">A</div>
                    <div class="role-title">Admin</div>
                    <div class="role-description">
                        Manage the entire AquaGo platform. Stations • Customers • Orders • Analytics
                    </div>
                    <a href="{{ route('admin.login') }}" class="btn btn-dark w-100" style="background-color: #0a2957;">Explore Admin</a>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-muted small">
        AquaGo — one platform for customers, local water stations, and platform administrators.
    </div>
</div>
@endsection
