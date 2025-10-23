@extends('layouts.app')

@section('title', 'Order History')

@section('content')
<style>
    /* === Blue-Violet Professional Theme === */
    :root {
        --primary-blue: #3a0ca3;
        --accent-violet: #7209b7;
        --light-bg: #f5f7fa;
        --card-bg: #ffffff;
        --text-dark: #1a1a1a;
        --text-muted: #6c757d;
    }

    body {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-violet));
        background-attachment: fixed;
        color: var(--text-dark);
        font-family: 'Poppins', sans-serif;
        transition: background 0.5s ease-in-out;
    }

    .card {
        background-color: var(--card-bg);
        border-radius: 16px;
        border: none;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(58, 12, 163, 0.25);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--accent-violet));
        color: #fff;
        border: none;
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
        padding: 1rem 1.5rem;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.15);
    }

    .card-header h4 {
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    table {
        border-collapse: separate;
        border-spacing: 0 0.75rem;
    }

    thead {
        background-color: rgba(58, 12, 163, 0.08);
        color: var(--primary-blue);
        text-transform: uppercase;
        font-size: 0.85rem;
        font-weight: 600;
    }

    tbody tr {
        background-color: #fff;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    tbody tr:hover {
        background-color: rgba(114, 9, 183, 0.05);
        transform: scale(1.01);
    }

    td, th {
        vertical-align: middle !important;
        padding: 0.75rem 1rem !important;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.5em 0.8em;
        border-radius: 6px;
        font-weight: 600;
    }

    .badge.bg-success {
        background-color: #28a745 !important;
    }

    .badge.bg-warning {
        background-color: #f9b234 !important;
        color: #212529 !important;
    }

    .badge.bg-secondary {
        background-color: #6c757d !important;
    }

    .alert {
        border-radius: 12px;
        background-color: rgba(255, 255, 255, 0.85);
        border: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .alert a {
        color: var(--accent-violet);
        font-weight: 600;
        text-decoration: none;
    }

    .alert a:hover {
        text-decoration: underline;
    }

    .text-muted {
        color: var(--text-muted) !important;
    }

    /* Animation for page fade-in */
    .container {
        animation: fadeIn 0.7s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Responsive */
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
            padding-left: 1rem;
            font-weight: 600;
            color: var(--primary-blue);
            text-align: left;
        }
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- Order History Card --}}
            <div class="card">
                <div class="card-header text-center">
                    <h4 class="mb-0">My Order History</h4>
                </div>
                <div class="card-body">

                    @if($orders->isEmpty())
                        <div class="alert text-center mt-3">
                            You have no previous orders yet. 
                            <a href="{{ url('/tshirts') }}">Shop now</a>
                        </div>
                    @else
                        <table class="table align-middle">
                            <thead class="text-center">
                                <tr>
                                    <th>Order #</th>
                                    <th>Items</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Ordered On</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td data-label="Order #" class="text-center fw-bold">{{ $order->id }}</td>
                                        <td data-label="Items">
                                            <ul class="list-unstyled mb-0">
                                                @if(!empty($order->items))
            @foreach($order->items as $item)
                <li>
                    {{ $item->tshirt->name ?? 'Deleted Item' }}
                    (x{{ $item->quantity }}) -
                    ₱{{ number_format($item->tshirt->price ?? 0, 2) }}
                </li>
            @endforeach
        @else
            <li class="text-muted">No items found</li>
        @endif
                                            </ul>
                                        </td>
                                        <td data-label="Total" class="text-center text-success fw-bold">
                                            ₱{{ number_format($order->total_amount, 2) }}
                                        </td>
                                        <td data-label="Status" class="text-center">
                                            @if($order->status === 'Completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($order->status === 'Pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-secondary">Cancelled</span>
                                            @endif
                                        </td>
                                        <td data-label="Date" class="text-center text-muted">
                                            {{ $order->created_at->format('M d, Y h:i A') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
