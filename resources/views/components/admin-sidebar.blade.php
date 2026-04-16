<aside id="sidebar-wrapper">
    <div class="sidebar-brand">
        <a href="/"> <img alt="image" src="{{ asset('image/logo-1-2.png') }}" class="header-logo" />
            <span class="logo-name text-danger">डिजिटल पत्रिका</span>
        </a>
    </div>
    <ul class="sidebar-menu">
        <li class="menu-header">Main</li>
        <li class="dropdown {{ Request::routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
        </li>

        <li class="dropdown {{ Request::routeIs('admin.category*') ? 'active' : '' }}">
            <a href="{{ route('admin.category.index') }}" class="nav-link"><i
                    data-feather="tag"></i><span>Category</span></a>
        </li>

        <li class="dropdown {{ Request::routeIs('admin.article*') ? 'active' : '' }}">
            <a href="{{ route('admin.article.index') }}" class="nav-link"><i
                    data-feather="file-text"></i><span>Article</span></a>
        </li>

        <li class="dropdown {{ Request::routeIs('admin.advertise*') ? 'active' : '' }}">
            <a href="{{ route('admin.advertise.index') }}" class="nav-link"><i
                    data-feather="image"></i><span>Advertise</span></a>
        </li>


    </ul>
</aside>
