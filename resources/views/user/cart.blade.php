@extends('layouts.app')

@section('title', 'My Cart')

@section('content')
<style>
    /* === Blue & Violet Gradient Theme === */
    :root {
        --primary-blue: #3a0ca3;
        --secondary-violet: #4361ee;
        --gold-accent: #f9b234;
        --text-color: #1a1a1a;
        --white: #ffffff;
    }

    /* === Background Animation === */
    body {
        background: linear-gradient(135deg, var(--secondary-violet), var(--primary-blue));
        background-size: 200% 200%;
        animation: gradientShift 10s ease infinite;
        font-family: 'Poppins', sans-serif;
        color: var(--text-color);
        transition: background-color 0.5s ease-in-out;
    }

    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* === Container & Card === */
    .container {
        animation: fadeIn 1s ease;
    }

    .card {
        border-radius: 14px;
        border: none;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    /* === Headings === */
    h2 {
        color: var(--white);
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 1.5rem;
        text-shadow: 1px 1px 5px rgba(0, 0, 0, 0.2);
    }

    /* === Table === */
    table {
        border-collapse: separate;
        border-spacing: 0 0.5rem;
    }

    table thead {
        background-color: var(--primary-blue);
        color: #fff;
        text-transform: uppercase;
        font-size: 0.9rem;
        border-radius: 10px;
    }

    table tbody tr {
        background-color: #fff;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    table tbody tr:hover {
        background-color: rgba(249, 178, 52, 0.15);
        transform: scale(1.01);
    }

    td, th {
        vertical-align: middle !important;
    }

    img {
        border-radius: 8px;
        border: 2px solid var(--gold-accent);
        object-fit: cover;
    }

    /* === Buttons === */
    .btn-primary {
        background-color: var(--secondary-violet);
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: var(--primary-blue);
        transform: scale(1.05);
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background-color: #b52b27;
        transform: scale(1.05);
    }

    .btn-success {
        background-color: var(--gold-accent);
        color: var(--text-color);
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background-color: #e3a222;
        transform: scale(1.05);
    }

    /* === Summary === */
    h4.fw-bold {
        color: var(--secondary-violet);
        font-weight: 700;
    }

    /* === Empty Cart === */
    .empty-cart {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 14px;
        padding: 3rem;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        backdrop-filter: blur(10px);
    }

    .empty-cart h5 {
        color: #6c757d;
        font-weight: 500;
    }

    /* === Page Animation === */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* === Responsive Adjustments === */
    @media (max-width: 768px) {
        table thead {
            display: none;
        }

        table, tbody, tr, td {
            display: block;
            width: 100%;
        }

        tr {
            margin-bottom: 1rem;
            border-bottom: 2px solid #eee;
            padding-bottom: 1rem;
        }

        td {
            text-align: right;
            padding-left: 50%;
            position: relative;
        }

        td::before {
            content: attr(data-label);
            position: absolute;
            left: 0;
            width: 50%;
            padding-left: 15px;
            font-weight: 600;
            text-align: left;
            color: var(--primary-blue);
        }
    }
</style>

<div class="container mt-5 mb-5">
    <h2 class="text-center">My Shopping Cart</h2>

    {{-- If cart is empty --}}
    @if(count($cartItems) === 0)
        <div class="empty-cart text-center mt-5">
            <h5>Your cart is currently empty.</h5>
            <a href="{{ url('/tshirts') }}" class="btn btn-primary mt-4 px-4">Browse T-Shirts</a>
        </div>
    @else
        {{-- Cart Table --}}
        <div class="card shadow-sm p-3 border-0">
            <div class="card-body">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($cartItems as $item)
                            @php $total = $item->tshirt->price * $item->quantity; @endphp
                            @php $grandTotal += $total; @endphp
                            <tr>
                                <td data-label="Image">
                                    @if($item->tshirt->image)
                                        <img src="{{ asset('storage/' . $item->tshirt->image) }}" width="60" height="60" alt="{{ $item->tshirt->name }}">
                                    @else
                                        <img src="{{ asset('images/default-tshirt.jpg') }}" width="60" height="60" alt="No image">
                                    @endif
                                </td>
                                <td data-label="Name">{{ $item->tshirt->name }}</td>
                                <td data-label="Size">{{ $item->tshirt->size }}</td>
                                <td data-label="Price">₱{{ number_format($item->tshirt->price, 2) }}</td>
                                <td data-label="Quantity">{{ $item->quantity }}</td>
                                <td data-label="Total">₱{{ number_format($total, 2) }}</td>
                                <td data-label="Action">
                                    <form action="{{ url('/cart/remove/' . $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger px-3">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Cart Summary --}}
                <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">
                    <h4 class="fw-bold mb-3 mb-md-0">Grand Total: ₱{{ number_format($grandTotal, 2) }}</h4>
                   <form action="{{ url('/checkout') }}" method="GET">
<form action="{{ url('/checkout') }}" method="GET">

                        @csrf
                        <input type="hidden" name="amount" value="{{ $grandTotal }}">
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            Proceed to Checkout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
