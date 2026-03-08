@php
    $CRouteArra = explode('.',Route::currentRouteName());
    $currentRoute = ($CRouteArra) ? $CRouteArra[0] : '';
    $menuopen = '';
@endphp
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="{{ route('dashboard.index') }}" class="brand-link">
            <!--begin::Brand Image-->
            <img src="" alt="" class="brand-image opacity-75 shadow"/>
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">EXAMINER</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->

        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
              <li class="nav-item">
                <a href="route('home') " class="nav-link" target="_blank">
                  <i class="nav-icon bi bi-buildings-fill"></i>
                  <p>Frontend</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('company.index') }}" class="nav-link {{ ($currentRoute == 'company')?'active':''}}">
                  <i class="nav-icon bi bi-house-gear-fill"></i> <p>Info</p>
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link">
                  <i class="nav-icon bi bi-gear-wide-connected"></i> <p> SETUP <i class="nav-arrow bi bi-chevron-right"></i></p>
                </a>

                <ul class="nav nav-treeview">

                  <li class="nav-item">
                    <a href="{{ route('heroimage.index') }}" class="nav-link {{ ($currentRoute == 'heroimage')?'active':''}}">
                      <i class="nav-icon bi bi-house-gear-fill"></i> <p>Hero Image Setup</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('color.index') }}" class="nav-link {{ ($currentRoute == 'color')?'active':''}}">
                      <i class="nav-icon bi bi-house-gear-fill"></i> <p>Color Setup</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('size.index') }}" class="nav-link {{ ($currentRoute == 'size')?'active':''}}">
                      <i class="nav-icon bi bi-house-gear-fill"></i> <p>Size Setup</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('category.index') }}" class="nav-link {{ ($currentRoute == 'category')?'active':''}}">
                      <i class="nav-icon bi bi-house-gear-fill"></i> <p>Category Setup</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="{{ route('brand.index') }}" class="nav-link {{ ($currentRoute == 'brand')?'active':''}}">
                      <i class="nav-icon bi bi-house-gear-fill"></i> <p>Brand Setup</p>
                    </a>
                  </li>
                </ul>
              </li>

              <!--  -->
              <li class="nav-item">
                <a href="{{ route('product.index') }}" class="nav-link {{ ($currentRoute == 'product')?'active':''}}">
                  <i class="nav-icon bi bi-house-gear-fill"></i> <p>Product Setup</p>
                </a>
              </li>

              <li class="nav-item">
                <a href="{{ route('rules.index') }}" class="nav-link {{ ($currentRoute == 'rules')?'active':''}}">
                  <i class="nav-icon bi bi-house-gear-fill"></i> <p>Rules Setup</p>
                </a>
              </li>
              

              <li class="nav-item">
                <!-- route('note.index') }}" class="nav-link {{ ($currentRoute == 'notesetup')?'active':''}}"> -->
                <a href="" class="nav-link">
                  <i class="nav-icon bi bi-file-earmark-text"></i> <p>Note's</p>
                </a>
              </li>
              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>