<li class="nav-header">
    Halaman Utama
</li>
<li class="nav-item">
    <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Beranda</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ url('/admin/orders') }}" class="nav-link {{ request()->is('admin/orders*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shopping-cart"></i>
        <p>Orders</p>
    </a>
</li>
<li class="nav-header">MASTER</li>
<li class="nav-item">
    <a href="{{ url('/admin/products') }}" class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shopping-bag"></i>
        <p>Products</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ url('/admin/categories') }}" class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tags"></i>
        <p>Categories</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ url('/admin/users') }}" class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users"></i>
        <p>Users</p>
    </a>
</li>
<li class="nav-item">
    <a href="{{ url('/admin/unit') }}" class="nav-link {{ request()->is('admin/unit*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-cog"></i>
        <p>Unit</p>
    </a>
</li>
