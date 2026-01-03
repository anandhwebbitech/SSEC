<nav class="navbar navbar-expand-lg navbar-light navbar-custom p-3 mb-3">
  <div class="container-fluid p-0">

    <!-- MOBILE MENU TOGGLE -->
    
        <button class="btn btn-outline-secondary " id="toggleSidebar">
        ☰
    </button>
    

    <!-- Search -->
    <form class="d-flex w-50 me-auto ms-4">
      <input class="form-control" type="search" placeholder="Search for results...">
    </form>

    <!-- Right Icons -->
    <ul class="navbar-nav ms-auto align-items-center">
      <!-- <li class="nav-item dropdown me-3">
        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#">🔔</a>
        <ul class="dropdown-menu dropdown-menu-end p-2">
          <li><a class="dropdown-item" href="#">Notification</a></li>
        </ul>
      </li> -->

      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle fw-semibold" data-bs-toggle="dropdown" href="#">
          <img src="{{ asset('assets/img/new-images/logo.webp') }}" class="rounded-circle me-1" width="32">

          Admin
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <!--<li><a class="dropdown-item" href="#">Profile</a></li>-->
          <!--<li><a class="dropdown-item" href="#">Change Password</a></li>-->
          <li><form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item text-danger">Logout</button>
            </form>
        </li>
        </ul>
      </li>
    </ul>

  </div>
</nav>
