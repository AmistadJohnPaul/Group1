@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Checkout Card --}}
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center rounded-top-4">
                    <h4 class="fw-bold mb-0">🧾 Checkout Summary</h4>
                </div>
                <div class="card-body">

                    {{-- Display cart items --}}
                    @if($cartItems->isEmpty())
                        <div class="alert alert-warning text-center">
                            Your cart is empty. <a href="{{ url('/tshirts') }}">Shop now</a> 🛍️
                        </div>
                    @else
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Product</th>
                                    <th>Size</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $grandTotal = 0; @endphp
                                @foreach($cartItems as $item)
                                    @php
                                        $total = $item->tshirt->price * $item->quantity;
                                        $grandTotal += $total;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ asset('storage/' . $item->tshirt->image) }}" 
                                                     alt="{{ $item->tshirt->name }}" 
                                                     style="width: 60px; height: 60px; object-fit: cover;" 
                                                     class="rounded me-2">
                                                <span>{{ $item->tshirt->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">{{ $item->tshirt->size }}</td>
                                        <td class="text-center">₱{{ number_format($item->tshirt->price, 2) }}</td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-center fw-bold">₱{{ number_format($total, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{-- Total --}}
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <h5 class="fw-bold mb-0">Grand Total:</h5>
                            <h4 class="text-success fw-bold mb-0">₱{{ number_format($grandTotal, 2) }}</h4>
                        </div>

                        {{-- Checkout Form --}}
                        <form action="{{ route('checkout.process') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="amount" value="{{ $grandTotal }}">
                            <div class="text-center">
                                <button type="submit" class="btn btn-success px-4 py-2 rounded-pill">
                                    💳 Confirm Payment
                                </button>
                                <a href="{{ url('/cart') }}" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                                    🛒 Back to Cart
                                </a>
                            </div>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
