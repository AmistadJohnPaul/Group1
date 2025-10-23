@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header bg-success text-white text-center rounded-top-4">
            <h4 class="fw-bold mb-0">🧾 Order #{{ $order->id }} Details</h4>
        </div>
        <div class="card-body">

            {{-- Customer Info --}}
            <h5 class="fw-bold mb-3">Customer Information</h5>
            <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>

            {{-- Order Info --}}
            <h5 class="fw-bold mt-4 mb-3">Order Information</h5>
            <p><strong>Total Amount:</strong> ₱{{ number_format($order->total, 2) }}</p>
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Ordered On:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>

            {{-- Products --}}
            <h5 class="fw-bold mt-4 mb-3">Products in this Order</h5>
            @if($order->orderItems->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light text-center">
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Quantity</th>
                                <th>Price (₱)</th>
                                <th>Subtotal (₱)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $index => $item)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $item->tshirt->name ?? 'N/A' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">₱{{ number_format($item->price, 2) }}</td>
                                    <td class="text-end">₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted">No products found in this order.</p>
            @endif

            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">← Back to Orders</a>

        </div>
    </div>
</div>
@endsection
