<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar"
    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">StockFlow</div>
    </a
    <!-- Divider -->
    <hr class="sidebar-divider my-0">
    <!-- Heading -->
    <div class="sidebar-heading">
        CRUDS
    </div
    <!-- Nav Item - Categorias -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('categorias.index') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Categorias</span>
        </a>
    </li
    <!-- Nav Item - Utilities Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('articulos.index') }}">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Artículos</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('prestamos.index') }}">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Préstamos</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('roles.index') }}">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Roles</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('usuarios.index') }}">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Usuarios</span>
        </a>
    </li>
</ul>
<!-- End of Sidebar -->
