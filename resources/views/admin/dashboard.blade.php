@extends('admin.layouts.app')

@section('content')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".card p");
    counters.forEach(counter => {
        const target = parseFloat(counter.innerText.replace(/[₱,]/g, '')) || 0;
        let current = 0;
        const increment = target / 50; // speed
        const interval = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(interval);
            }
            counter.innerText = counter.innerText.includes("₱")
                ? "₱" + current.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})
                : Math.floor(current);
        }, 20);
    });
});
</script>

<style>
/* ===== Dashboard Styling ===== */
.dashboard-container {
    padding: 30px;
    animation: fadeIn 0.8s ease-in-out;
    background: #f9fafb;
    min-height: 100vh;
    font-family: "Poppins", sans-serif;
}

.dashboard-title {
    font-size: 2rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
    text-align: center;
}

.dashboard-subtitle {
    font-size: 1.1rem;
    color: #555;
    text-align: center;
    margin-bottom: 30px;
}

.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.card {
    background: linear-gradient(135deg, #ffffff, #f1f1f1);
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: all 0.3s ease;
    transform: translateY(0);
    animation: slideUp 0.6s ease forwards;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    background: linear-gradient(135deg, #f3f4f6, #ffffff);
}

.card h3 {
    font-size: 1.2rem;
    color: #444;
    margin-bottom: 10px;
}

.card p {
    font-size: 1.8rem;
    font-weight: bold;
    color: #007bff;
}

/* ===== Recent Orders Table ===== */
.recent-orders {
    background: #fff;
    border-radius: 16px;
    padding: 20px 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    animation: fadeInUp 1s ease;
}

.recent-orders h2 {
    font-size: 1.4rem;
    font-weight: 600;
    margin-bottom: 20px;
    color: #333;
}

.orders-table {
    width: 100%;
    border-collapse: collapse;
    overflow: hidden;
}

.orders-table th {
    background: #007bff;
    color: #fff;
    text-align: left;
    padding: 12px;
    font-weight: 500;
    font-size: 0.95rem;
}

.orders-table td {
    padding: 12px;
    border-bottom: 1px solid #e5e5e5;
    font-size: 0.95rem;
    color: #555;
}

.orders-table tr:hover {
    background: #f0f4ff;
    transition: 0.3s;
}

/* ===== Order Status Styling ===== */
.status {
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    text-transform: capitalize;
}

.status.pending { background: #fff3cd; color: #856404; }
.status.completed { background: #d4edda; color: #155724; }
.status.cancelled { background: #f8d7da; color: #721c24; }

/* ===== Animations ===== */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slideUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<div class="dashboard-container">
    <h1 class="dashboard-title">Admin Dashboard</h1>
    <p class="dashboard-subtitle">Welcome back, {{ Auth::user()?->name }} 👋</p>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Users</h3>
            <p>{{ $totalUsers ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Total T-Shirts</h3>
            <p>{{ $totalTShirts ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <p>{{ $totalOrders ?? 0 }}</p>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <p>₱{{ number_format($totalRevenue ?? 0, 2) }}</p>
        </div>
    </div>

    <div class="recent-orders">
        <h2>Recent Orders</h2>
        <table class="orders-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total Price</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentOrders ?? [] as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                        <td>₱{{ number_format($order->total_price, 2) }}</td>
                        <td>
                            <span class="status {{ strtolower($order->status) }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:15px; color:#888;">
                            No recent orders found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
