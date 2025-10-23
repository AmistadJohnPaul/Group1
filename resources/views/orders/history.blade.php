@extends('layouts.app')

@section('title', 'Order History')

@section('content')
<div class="container mt-5">
    <h3 class="fw-bold mb-4 text-center">🧾 My Order History</h3>

    @if($orders->isEmpty())
        <div class="text-center text-muted">
            <p>No orders yet 😢</p>
            <a href="{{ route('tshirts.index') }}" class="btn btn-primary">Shop Now</a>
        </div>
    @else
        @foreach($orders as $order)
            <div class="card mb-4 shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="card-title">Order #{{ $order->id }}</h5>
                    <p>Status: <strong>{{ $order->status }}</strong></p>
                    <p>Total: ₱{{ number_format($order->total_price, 2) }}</p>
                    <hr>
                    <ul class="list-group">
                        @foreach($order->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $item->tShirt->name }} × {{ $item->quantity }}</span>
                                <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-3 text-end">
                        <a href="{{ route('order.show', $order->id) }}" class="btn btn-outline-primary btn-sm">View Details</a>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection
