{{-- File này chứa nội dung của <aside class="app-sidebar ..."> --}}
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="{{ route('admin.dashboard') }}" class="brand-link">
            <img src="{{ asset('adminlte/assets/img/AdminLTELogo.png') }}" alt="AdminLTE Logo"
                class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light">BeeFast Admin</span>
        </a>
    </div>

    <!-- Sidebar content -->
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <!-- Sidebar Menu -->
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
                
                {{-- LINK DASHBOARD --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" 
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- PHÂN CÁCH --}}
                <li class="nav-header">QUẢN LÝ</li>

                {{-- LINK QUẢN LÝ USER --}}
                <li class="nav-item">
                    {{-- Chúng ta sẽ tạo route 'admin.users.index' ở bước sau --}}
                    <a href="#" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-users"></i>
                        <p>Quản lý Users</p>
                    </a>
                </li>

                {{-- LINK QUẢN LÝ SẢN PHẨM (MENU LỒNG NHAU) --}}
                <li class="nav-item {{ request()->routeIs('admin.products.*') || request()->routeIs('admin.categories.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fa-solid fa-laptop"></i>
                        <p>
                            Quản lý Sản phẩm
                            <i class="nav-arrow fa-solid fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            {{-- Route 'admin.products.index' (bước sau) --}}
                            <a href="#" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-list"></i>
                                <p>Tất cả Sản phẩm</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            {{-- Route 'admin.categories.index' (bước sau) --}}
                            <a href="#" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                                <i class="nav-icon fa-solid fa-tags"></i>
                                <p>Loại sản phẩm</p>
                            </a>
                        </li>
                    </ul>
                </li>

                 {{-- LINK QUẢN LÝ ĐƠN HÀNG --}}
                 <li class="nav-item">
                    {{-- Route 'admin.orders.index' (bước sau) --}}
                    <a href="#" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="nav-icon fa-solid fa-receipt"></i>
                        <p>Quản lý Đơn hàng</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div> <!-- /.sidebar-wrapper -->
</aside> <!-- /.app-sidebar -->
