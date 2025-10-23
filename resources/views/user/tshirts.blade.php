@extends('layouts.app')

@section('title', 'Available T-Shirts')

@section('content')
<style>
    /* === Page Background === */
    body {
        background: linear-gradient(135deg, #6A5ACD 0%, #1E90FF 100%);
        font-family: 'Poppins', sans-serif;
        color: #fff;
    }

    /* === Card Container === */
    .tshirt-card {
        background: #ffffff;
        border: none;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .tshirt-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.25);
    }

    .tshirt-card img {
        height: 260px;
        object-fit: cover;
    }

    .tshirt-card .card-body {
        color: #333;
        text-align: center;
    }

    .tshirt-card h5 {
        font-weight: bold;
        color: #4B0082;
    }

    .tshirt-card h6 {
        color: #1E90FF;
    }

    .tshirt-card .btn {
        background: linear-gradient(90deg, #1E90FF, #6A5ACD);
        border: none;
        color: #fff;
        transition: background 0.3s ease;
    }

    .tshirt-card .btn:hover {
        background: linear-gradient(90deg, #6A5ACD, #1E90FF);
    }

    .header-title {
        font-weight: 700;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
    }
</style>

<div class="container mt-5 mb-5">
    <h2 class="text-center fw-bold mb-5 header-title">💎 Available T-Shirts</h2>

    <div class="row justify-content-center">
        @forelse($tshirts as $shirt)
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="tshirt-card">
                    {{-- ✅ Image --}}
                    @php
                        $imagePath = $shirt->image 
                            ? asset('storage/' . $shirt->image)
                            : asset('images/tshirt1.jpg'); // fallback image
                    @endphp
                    <img src="{{ $imagePath }}" class="card-img-top" alt="{{ $shirt->name }}">

                    {{-- ✅ Details --}}
                    <div class="card-body">
                        <h5>{{ $shirt->name }}</h5>
                        <p class="text-muted mb-1">Size: {{ $shirt->size }}</p>
                        <h6>₱{{ number_format($shirt->price, 2) }}</h6>

                        <a href="{{ url('/tshirts/' . $shirt->id) }}" class="btn w-100 mt-3">
                            View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center mt-5">
                <h5 class="text-light">No T-shirts found 😢</h5>
            </div>
        @endforelse
    </div>
</div>
@endsection
