<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

{{-- <aside class="main-sidebar sidebar-dark-primary elevation-4" style="font-family: 'Poppins', sans-serif">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{ asset('assets/images/eduvanta-favicon.png') }}" alt="Eduvanta Logo" class="img-fluid" style="max-width: 50px;">
      <span class="brand-text font-weight-light">EDUVANTA</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{ asset('assets/images/admin-pfp.avif') }}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{ Auth::user()->name }}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          
          <li class="nav-item">
            <a href="/dashboard" class="nav-link {{ (request()->is('dashboard')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dashboard
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="/users" class="nav-link {{ (request()->is('users')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Users
              </p>
            </a>
          </li>

          <li class="nav-item">
            <a href="/logout" class="nav-link {{ (request()->is('logout')) ? 'active' : '' }}">
              <i class="nav-icon fas fa-power-off"></i>
              <p>
                Logout
              </p>
            </a>
          </li>
          
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside> --}}

<aside class="main-sidebar mt-auto elevation-4" style="font-family: 'Poppins', sans-serif; height: 100vh; position: fixed; background-color: #1E3A8A; color: white;">
  <div class="d-flex flex-column shrink-0 p-5 text-bg-dark" bis_skin_checked="1">
    <a href="/dashboard" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
      <svg class="bi pe-none me-2" width="30" height="32" aria-hidden="true"><use xlink:href="#bootstrap"></use></svg>
        {{-- <span class="fs-4"><img src="assets/images/eduvanta-favicon.png" alt="Eduvanta Logo" style="max-width: 50px;"> Eduvanta</span> --}}
        <span class="fs-4"><img src="{{ asset('assets/images/eduvanta-logo-white.png') }}" alt="Eduvanta Logo" style="justify-content: center; display: flex; max-width: 10rem; padding-top: 1rem; padding-bottom: 1rem; border-bottom: 1px solid"></span>
    </a> <hr> 
    <div>   
      <ul class="nav nav-pills flex-column mb-auto" style="gap: 1.5rem;">
        <li style="justify-content: center; display: flex; width: 100%; text-wrap-mode: nowrap;">
          <a href="{{ route('dashboard') }}" class="nav-link d-flex justify-content-center w-100 text-nowrap rounded-pill {{ request()->is('dashboard') ? 'bg-info text-white' : 'text-white' }}">
            @include("icons.dashboard")
            Dashboard
          </a>
        </li>
        <li style="justify-content: center; display: flex; width: 100%; text-wrap-mode: nowrap;">
          <a href="{{ route('users') }}" class="nav-link d-flex justify-content-center w-100 text-nowrap rounded-pill {{ request()->is('users') ? 'bg-info text-white' : 'text-white' }}">
            @include("icons.users")
            Users
          </a>
        </li>
        <li style="justify-content: center; display: flex; width: 100%; text-wrap-mode: nowrap;">
          <a href="{{ route('admin.courses') }}" class="nav-link d-flex justify-content-center w-100 text-nowrap rounded-pill {{ request()->is('admin/courses*') ? 'bg-info text-white' : 'text-white' }}">
            @include("icons.courses")
            Courses
          </a>
        </li>
      </ul>
    </div>
    <hr>
    <div class="gaib" style="padding-top: 15rem">
      {{-- <h1>HALOOOOOOOOOOOOOOOOOOOOOOOO</h1> --}}
    </div>
    <div class="dropup mt-auto text-center" bis_skin_checked="1">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" style="justify-content: space-around;">
          <img src="{{ asset('assets/images/admin-pfp.avif') }}" alt="" width="32" height="32" class="rounded-circle me-2">
          <strong>{{ Auth::user()->name }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end text-small shadow" style="justify-items: center;">
          <li><a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="cursor: pointer">Sign out</a></li>
        </ul>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="cursor: pointer; display: none;"> @csrf </form>
    </div>
  </div>
  
</aside>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>