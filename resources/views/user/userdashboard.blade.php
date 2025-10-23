@extends('layouts.app')

@section('content')
<style>
    /* === Background === */
    body {
        background: url("{{ asset('image/tmc-logo.jpg') }}") no-repeat center center fixed;
        background-size: cover;
        font-family: 'Poppins', sans-serif;
        position: relative;
        color: #1a1a1a;
    }

    /* === Transparent Overlay === */
    .overlay {
        background-color: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(3px);
        min-height: 100vh;
    }

    /* === Navbar === */
    .navbar-custom {
        background: rgba(0, 51, 102, 0.9);
        backdrop-filter: blur(5px);
        border-bottom: 2px solid #ffd700;
    }

    .navbar-brand {
        color: #ffd700 !important;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .nav-link {
        color: #e6e6e6 !important;
        font-weight: 500;
        transition: 0.3s;
    }

    .nav-link:hover {
        color: #ffd700 !important;
        text-shadow: 0 0 8px rgba(255, 215, 0, 0.7);
    }

    /* === Buttons === */
    .btn-logout, .btn-profile {
        font-weight: 600;
        border-radius: 10px;
        border: none;
        transition: all 0.3s ease;
        padding: 6px 16px;
    }

    .btn-logout {
        background-color: #ffd700;
        color: #003366;
    }

    .btn-profile {
        background-color: #003366;
        color: #ffd700;
        margin-right: 10px;
    }

    .btn-logout:hover {
        background-color: #ffcc00;
        transform: scale(1.05);
    }

    .btn-profile:hover {
        background-color: #004080;
        transform: scale(1.05);
    }

    /* === Dashboard Card === */
    .dashboard-card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        color: #002147;
        animation: fadeIn 1s ease-in-out;
        margin-top: 100px;
        padding: 40px;
    }

    .dashboard-card h2 {
        color: #003366;
        font-weight: 700;
    }

    .dashboard-card p {
        color: #333;
        font-size: 15px;
    }

    /* === Feature Cards === */
    .feature-card {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(0, 51, 102, 0.2);
        border-radius: 15px;
        transition: all 0.3s ease;
        color: #002147;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 215, 0, 0.15);
        border-color: #ffd700;
        box-shadow: 0 5px 20px rgba(255, 215, 0, 0.5);
    }

    .feature-card h5 {
        color: #003366;
        font-weight: 700;
    }

    .feature-card p {
        color: #333;
    }

    .btn-custom {
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.3s ease;
        border: none;
        padding: 8px 16px;
    }

    .btn-custom.btn-primary { background-color: #003366; color: #fff; }
    .btn-custom.btn-warning { background-color: #ffd700; color: #003366; }
    .btn-custom.btn-success { background-color: #198754; color: #fff; }
    .btn-custom.btn-secondary { background-color: #6c757d; color: #fff; }

    .btn-custom:hover {
        transform: scale(1.05);
        opacity: 0.95;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<!-- === Navigation Bar === -->
<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">👕 TMC T-Shirt Store</a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon text-light"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Profile Button with Icon -->
                <li class="nav-item">
                    <a href="/profile" class="btn btn-profile">
                        <i class="bi bi-person-circle"></i> Profile
                    </a>
                </li>

                <!-- Logout Button -->
                <li class="nav-item">
                    <form action="/logout" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- === Dashboard Content === -->
<div class="overlay">
    <div class="container">
        <div class="dashboard-card text-center">
            <h2 class="mb-3">Welcome, {{ Auth::user()->name }}!</h2>
            <p>This is your personalized user dashboard. Manage your profile, view your orders, and track your history below.</p>

            <hr>

            <div class="row text-center mt-4">
                <div class="col-md-3 mb-3">
                    <div class="feature-card p-3">
                        <div class="card-body">
                            <h5>🛍️ Browse T-Shirts</h5>
                            <p>View and select available T-shirts.</p>
                            <a href="/tshirts" class="btn btn-custom btn-primary w-100">View T-Shirts</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="feature-card p-3">
                        <div class="card-body">
                            <h5>🛒 My Cart</h5>
                            <p>See items you’ve added to your cart.</p>
                            <a href="/cart" class="btn btn-custom btn-warning w-100">View Cart</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="feature-card p-3">
                        <div class="card-body">
                            <h5>💳 Checkout</h5>
                            <p>Proceed to payment for your selected items.</p>
                            <a href="/checkout" class="btn btn-custom btn-success w-100">Checkout</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-3">
                    <div class="feature-card p-3">
                        <div class="card-body">
                            <h5>📦 Purchase History</h5>
                            <p>View your past transactions and payments.</p>
                            <a href="/history" class="btn btn-custom btn-secondary w-100">View History</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
