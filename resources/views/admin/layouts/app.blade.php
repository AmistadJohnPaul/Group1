<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title')</title>

    {{-- ✅ Include Laravel Vite assets (CSS + JS) --}}
   
</head>

<body>
    {{-- ✅ Top Navigation Bar --}}
    <nav class="admin-navbar">
        <div class="logo">👕 T-Shirt Admin</div>
        <button class="sidebar-toggle">☰</button>
        <div class="admin-user">
            <span>Welcome, {{ Auth::user()->name ?? 'Admin' }}</span>
          
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    {{-- ✅ Sidebar Navigation --}}
    <aside class="admin-sidebar">
        <ul>
            <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
            <li><a href="{{ route('admin.tshirts.index') }}" class="{{ request()->routeIs('admin.tshirts.*') ? 'active' : '' }}">T-Shirts</a></li>
            <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a></li>
            <li><a href="{{ route('admin.payments.index') }}" class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">Payments</a></li>
            <li><a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Users</a></li>
        </ul>
    </aside>

    {{-- ✅ Main Content Section --}}
    <main class="admin-content">
        @yield('content')
    </main>

    {{-- ✅ Footer --}}
    <footer class="admin-footer">
        <p>&copy; {{ date('Y') }} T-Shirt Shop | Admin Dashboard</p>
    </footer>
</body>
</html>
