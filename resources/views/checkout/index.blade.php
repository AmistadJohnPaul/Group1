@extends('layouts.app')
@section('title', 'Checkout')
@section('content')

<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="fw-bold mb-0">🧾 Checkout Summary</h4>
        </div>

        <div class="card-body">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>T-Shirt</th>
                        <th>Size</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                        <tr>
                            <td>{{ $item->tshirt->name }}</td>
                            <td>{{ $item->tshirt->size }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>₱{{ number_format($item->tshirt->price, 2) }}</td>
                            <td>₱{{ number_format($item->tshirt->price * $item->quantity, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <h5>Total: <span class="fw-bold text-success">₱{{ number_format($totalAmount, 2) }}</span></h5>
            </div>

            <form action="{{ route('checkout.process') }}" method="POST" class="text-center mt-4">
                @csrf
                <button type="submit" class="btn btn-lg btn-success">
                    ✅ Confirm Checkout
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
