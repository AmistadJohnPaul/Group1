@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="dashboard-container container">
    {{-- HEADER --}}
    <div class="dashboard-header d-flex justify-content-between align-items-center mt-4 mb-3">
        <h2 class="fw-bold text-light">👨‍💼 Admin Dashboard</h2>
       <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        Logout
    </button>
</form>
    </div>

    {{-- ALERT --}}
    <div class="alert alert-success shadow-sm border-0">
        Welcome back, <strong>{{ Auth::user()->name }}</strong>! You are logged in as an administrator.
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="quick-actions-section mt-5">
        <h4 class="fw-bold mb-4 text-light">⚙️ Quick Actions</h4>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card action-card text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-primary">👕 Manage T-Shirts</h5>
                        <p>Add, edit, or delete T-shirt products from the catalog.</p>
                        <a href="{{ url('/admin/tshirt') }}" class="btn btn-primary">Go to T-Shirts</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card action-card text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-warning">📦 Manage Categories</h5>
                        <p>Organize product categories and set prices.</p>
                        <a href="{{ url('/admin/categories') }}" class="btn btn-warning text-white">Go to Categories</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card action-card text-center">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-success">🧾 View Orders</h5>
                        <p>Monitor customer orders and payments.</p>
                        <a href="{{ url('/admin/orders') }}" class="btn btn-success">View Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- STATS --}}
    <div class="stats-section mt-5 mb-5">
        <h4 class="fw-bold mb-4 text-light">📊 Quick Stats</h4>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <h3>{{ \App\Models\Tshirt::count() }}</h3>
                    <p>T-shirts</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <h3>{{ \App\Models\User::where('is_admin', false)->count() }}</h3>
                    <p>Users</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card text-center">
                    <h3>{{ \App\Models\Cart::count() }}</h3>
                    <p>Cart Items</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CUSTOM DASHBOARD STYLE --}}
<style>
body {
    background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77);
    font-family: 'Poppins', sans-serif;
    min-height: 100vh;
    color: #f8f9fa;
}

.dashboard-container {
    padding-top: 40px;
    padding-bottom: 80px;
}

.dashboard-header {
    background: rgba(255, 255, 255, 0.08);
    padding: 20px 25px;
    border-radius: 15px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    backdrop-filter: blur(8px);
}

.card.action-card {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 215, 0, 0.2);
    border-radius: 15px;
    transition: all 0.3s ease;
    color: #e0e0e0;
}

.card.action-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 8px 20px rgba(255, 215, 0, 0.2);
}

.stat-card {
    background: rgba(13, 27, 42, 0.85);
    border-radius: 15px;
    border: 1px solid rgba(255, 215, 0, 0.2);
    padding: 25px;
    color: #fff;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-5px);
    background: rgba(255, 215, 0, 0.15);
}

.stat-card h3 {
    color: #ffd700;
    font-weight: 700;
}

.stat-card p {
    margin: 0;
    color: #f1f1f1;
    font-size: 0.9rem;
}

.btn-logout {
    background-color: #ffd700;
    color: #0d1b2a;
    font-weight: 600;
    border-radius: 25px;
    padding: 8px 20px;
    transition: all 0.3s ease;
}

.btn-logout:hover {
    background-color: #e6c200;
    color: #0d1b2a;
}

.alert-success {
    background: rgba(40, 167, 69, 0.15);
    color: #a8e6a2;
    border-left: 4px solid #28a745;
}

h2, h4 {
    letter-spacing: 1px;
}
</style>
@endsection
