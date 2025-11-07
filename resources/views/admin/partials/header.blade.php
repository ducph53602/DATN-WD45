{{-- File này chứa nội dung của <nav class="app-header ..."> --}}
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <!-- Sidebar Toggler -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="fa-solid fa-bars"></i>
                </a>
            </li>
        </ul>

        <!-- Right navbar links -->
        <ul class="navbar-nav ms-auto">
            <!-- User Menu Dropdown -->
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="{{ asset('adminlte/assets/img/user2-160x160.jpg') }}" class="user-image img-circle shadow"
                        alt="User Image">
                    <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <!-- User image -->
                    <li class="user-header bg-primary">
                        <img src="{{ asset('adminlte/assets/img/user2-160x160.jpg') }}" class="img-circle shadow"
                            alt="User Image">
                        <p>
                            {{ Auth::user()->name }}
                            <small>Member since {{ Auth::user()->created_at->format('M. Y') }}</small>
                        </p>
                    </li>
                    <!-- Menu Footer-->
                    <li class="user-footer">
                        <a href="{{ route('profile.edit') }}" class="btn btn-default btn-flat">Profile</a>
                        
                        {{-- Nút Đăng xuất --}}
                        <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-default btn-flat float-end">
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul> <!-- /.navbar-nav -->
    </div> <!-- /.container-fluid -->
</nav> <!-- /.app-header -->
