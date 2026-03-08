<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!--begin::Sidebar Brand-->
    <div class="sidebar-brand">
        <a href="{{ route('dashboard.index') }}" class="brand-link">
            <img src="{{ asset('assets/admin/img/AdminLTELogo.png') }}" alt="" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">ECOM</span>
        </a>
    </div>
    <!--end::Sidebar Brand-->
    @php
        $CRouteArra = explode('.',Route::currentRouteName());
        $currentRoute = ($CRouteArra) ? $CRouteArra[0] : '';
        $menuopen = '';
    @endphp
    
    <!--begin::Sidebar Wrapper-->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                

                <li class="nav-item">
                    <a href="{{ route('company.index') }}" class="nav-link {{ ($currentRoute == 'company')?'active':''}}">
                        <i class="nav-icon bi bi-buildings-fill"></i>
                        <p>Company</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ ($currentRoute == 'users')?'active':''}}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Users</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('news.index') }}" class="nav-link {{ ($currentRoute == 'news')?'active':''}}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>News</p>
                    </a>
                </li>                
                <li class="nav-item">
                    <a href="{{ route('videonews.index') }}" class="nav-link {{ ($currentRoute == 'videonews')?'active':''}}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Video News</p>
                    </a>
                </li>                
                <li class="nav-item">
                    <a href="{{ route('advertisement.index') }}" class="nav-link {{ ($currentRoute == 'advertisement')?'active':''}}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Advertisement</p>
                    </a>
                </li>                
                <li class="nav-item">
                    <a href="{{ route('archive.index') }}" class="nav-link {{ ($currentRoute == 'archive')?'active':''}}">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Archive</p>
                    </a>
                </li>
                
            </ul>
            <!--end::Sidebar Menu-->
        </nav>
    </div>
    <!--end::Sidebar Wrapper-->
</aside>