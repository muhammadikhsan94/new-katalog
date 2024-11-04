{{-- <header class="navbar navbar-light sticky-top flex-md-nowrap p-0 bg-dark">
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
</header> --}}
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark sidebar collapse">
  <div class="position-sticky pt-3 sidebar-sticky">
    <ul class="nav flex-column">
      <div class="text-center">
        <i class="fas fa-speedometer2 text-light fs-1"></i>
        <p class="text-light">E-KATALOG ADMIN</p>
      </div>
      <hr class="me-3 ms-3 mb-2 text-light">
      <li class="nav-item">
        <a id="dashboard" class="nav-link text-light" aria-current="page" href="/admin/dashboard">
          <span id="dashboard_icon" data-feather="pie-chart" class="align-text-bottom text-light"></span>
          Dashboard
        </a>
      </li>
      <li class="nav-item">
        <a id="orders" class="nav-link text-light" href="/admin/orders">
          <span id="orders_icon" data-feather="file" class="align-text-bottom text-light"></span>
          Orders
          <span class="badge text-bg-danger float-end">{{ $countPendingOrders }}</span>
        </a>
      </li>
      <hr class="me-3 ms-3 mb-2 text-light">
      <li class="nav-item">
        <a id="categories" class="nav-link text-light" href="/admin/categories">
          <span id="categories_icon" data-feather="list" class="align-text-bottom text-light"></span>
          Categories
        </a>
      </li>
      <li class="nav-item">
        <a id="products" class="nav-link text-light" href="/admin/products">
          <span id="products_icon" data-feather="shopping-cart" class="align-text-bottom text-light"></span>
          Products
        </a>
      </li>
      <li class="nav-item">
        <a id="users" class="nav-link text-light" href="/admin/users">
          <span id="users_icon" data-feather="users" class="align-text-bottom text-light"></span>
          Users
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-light" href="/auth/logout">
          <span data-feather="log-out" class="align-text-bottom text-light"></span>
          Log Out
        </a>
      </li>
    </ul>
  </div>
</nav>
