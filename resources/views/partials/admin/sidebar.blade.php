<nav class="navbar-default navbar-static-side" role="navigation">
    <div class="sidebar-collapse">
        <ul class="nav metismenu" id="side-menu">

            <li class="nav-header">
                <div class="dropdown profile-element">
                    <img alt="image" class="rounded-circle" src="{{ asset('assets/inspinia/img/profile_small.jpg') }}"/>
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                        <span class="block m-t-xs font-bold">Administrador</span>
                        <span class="text-muted text-xs block">Panel de control <b class="caret"></b></span>
                    </a>
                    <ul class="dropdown-menu animated fadeInRight m-t-xs">
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Inicio</a></li>
                        <li class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('dashboard') }}">Cerrar sesión</a></li>
                    </ul>
                </div>
                <div class="logo-element">
                    IN+
                </div>
            </li>

            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="fa fa-th-large"></i> <span class="nav-label">Dashboard</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <a href="{{ route('inventory.index') }}">
                    <i class="fa fa-cubes"></i> <span class="nav-label">Control de inventario</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <a href="{{ route('customers.index') }}">
                    <i class="fa fa-users"></i> <span class="nav-label">Gestión de clientes</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('pricing.*') ? 'active' : '' }}">
                <a href="{{ route('pricing.index') }}">
                    <i class="fa fa-tags"></i> <span class="nav-label">Administración de precios</span>
                </a>
            </li>

            <li class="{{ request()->routeIs('sales-reports.*') ? 'active' : '' }}">
                <a href="{{ route('sales-reports.index') }}">
                    <i class="fa fa-bar-chart-o"></i> <span class="nav-label">Reportes de ventas</span>
                </a>
            </li>

        </ul>
    </div>
</nav>
