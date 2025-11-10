<!-- HEADER -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top px-3">
  <button class="btn btn-outline-light me-3" id="sidebarToggleMain">
    <i class="bi bi-list fs-4"></i>
  </button>

  <a class="navbar-brand fw-bold text-uppercase" href="?page=dashboard">
    <i class="bi bi-mortarboard-fill text-primary me-1"></i> UMS
  </a>

  <div class="collapse navbar-collapse" id="navbarNav">
    <form class="d-none d-md-flex ms-3 w-50">
      <input class="form-control me-2" type="search" placeholder="Search here..." aria-label="Search">
      <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
    </form>
  </div>

  <ul class="navbar-nav ms-auto align-items-center">
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle text-white" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-person-circle fs-5 me-1"></i> Admin
      </a>
      <ul class="dropdown-menu dropdown-menu-end shadow-sm fade-down" aria-labelledby="profileDropdown">
        <li><a class="dropdown-item" href="#"><i class="bi bi-person-lines-fill me-2"></i>Profile</a></li>
        <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
      </ul>
    </li>
  </ul>
</nav>
