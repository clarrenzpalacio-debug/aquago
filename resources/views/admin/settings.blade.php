@extends('layouts.admin')

@section('title', 'AquaGo — Admin Settings')

@section('content')
<h2 class="fw-bold text-dark mb-1">Platform Settings</h2>
<p class="text-muted small mb-4">Configure platform fees, maintenance mode, and system parameters</p>

<div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
    <h5 class="fw-bold mb-3">Platform Commission Rate</h5>
    <div class="mb-3" style="max-width: 300px;">
        <input type="text" class="form-control" value="5%">
    </div>
    <button class="btn btn-sm text-white px-4" style="background-color: #6b4fd1;">Save Settings</button>
</div>
@endsection
