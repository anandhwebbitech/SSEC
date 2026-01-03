<div id="sidebar" class="sidebar p-3">

  <!-- Logo + Toggle -->
  <div class="d-flex align-items-center mb-4">
     <img class="black-logo" src="{{ asset('assets/img/new-images/logo-full.webp') }}" alt="black-logo" width="100" height="70">
    <h5 class="mb-0 logo-text">  Admin</h5>


    <!-- SIDEBAR COLLAPSE TOGGLE -->
    <button id="sidebarToggle" class="btn btn-sm ms-auto">
      <i class="bx bx-menu"></i>
    </button>
  </div>

  <hr>
<button class="btn btn-light border d-lg-none mb-3" id="closeSidebar" style="float:right;">
    ✖
</button>
  <!-- MENU -->
  <div class="mb-3 section-block">
    <small class="text-muted">MENU</small>
    <ul class="nav flex-column mt-2">
      <li class="nav-item mb-2">
        <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center">
          <span class="me-2">🏠</span> <span class="link-text">Dashboard</span>
        </a>
      </li>
    </ul>
  </div>

  <!-- COMPONENTS -->
  <div class="mb-3 section-block">
    <small class="text-muted">COMPONENTS</small>
    <ul class="nav flex-column mt-2">
     
      <li class="nav-item mb-2">
        <a  href="{{ route('admin.newsandevent') }}"
          class="nav-link {{ request()->routeIs('admin.newsandevent') ? 'active' : '' }}">
            <span class="me-2">📋</span><span class="link-text">News And Event's</span>
        </a>
      </li>
      <li class="nav-item mb-2"><a  href="{{ route('admin.blogs') }}" class="nav-link {{ request()->routeIs('admin.blogs') ? 'active' : '' }}"><span class="me-2">📊</span><span class="link-text">Blogs</span></a></li>
      
      <li class="nav-item mb-2"><a  href="{{ route('admin.popup') }}" class="nav-link {{ request()->routeIs('admin.popup') ? 'active' : '' }}"><span class="me-2">📊</span><span class="link-text">Pop Up</span></a></li>

    
    </ul>
  </div>

  <!-- SUBMENU -->


</div>
