<aside class="admin-sidebar">
    <div class="sidebar-header">
        <h2>Admin Menu</h2>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" 
               class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('admin.tshirts.index') }}" 
               class="{{ request()->routeIs('admin.tshirts.*') ? 'active' : '' }}">
                <i class="fas fa-tshirt"></i> Manage T-Shirts
            </a>
        </li>

        <li>
            <a href="{{ route('admin.orders.index') }}" 
               class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
        </li>

        <li>
            <a href="{{ route('admin.payments.index') }}" 
               class="{{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i> Payments
            </a>
        </li>

        <li>
            <a href="{{ route('admin.users.index') }}" 
               class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Users
            </a>
        </li>
    </ul>
</aside>
