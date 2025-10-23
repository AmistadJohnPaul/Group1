@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <h4>Order #{{ $order->id }}</h4>
            <p>Status: <strong>{{ $order->status }}</strong></p>
            <p>Total: ₱{{ number_format($order->total_price, 2) }}</p>
            <hr>

            <h5>Items:</h5>
            <ul class="list-group mb-3">
                @foreach($order->items as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $item->tShirt->name }} × {{ $item->quantity }}</span>
                        <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                    </li>
                @endforeach
            </ul>

            <a href="{{ route('order.history') }}" class="btn btn-secondary">⬅ Back to Orders</a>
        </div>
    </div>
</div>
@endsection
