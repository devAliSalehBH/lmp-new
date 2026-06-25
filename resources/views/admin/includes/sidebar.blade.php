<div class="main-sidebar">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand" style="margin-top: 20px;">
            <a href="/">
                <h2 style="color: #4f46e5; font-weight: bold; font-size: 20px;">LMP System</h2>
            </a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm" style="margin-top: 20px;">
            <a href="/">
                <h2 style="color: #4f46e5; font-weight: bold; font-size: 16px;">LMP</h2>
            </a>
        </div>

        <ul class="sidebar-menu">

            <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}" class="nav-link">
                    <i class="fas fa-chart-line icons"></i>
                    <span>{{ __('main.dashboard') }}</span>
                </a>
            </li>

            <li class="menu-header">{{ __('main.organization') }}</li>

            <li class="">
                <a href="#" class="nav-link">
                    <i class="fas fa-sitemap icons"></i>
                    <span>{{ __('main.org_structure') }}</span>
                </a>
            </li>

            <li class="menu-header">{{ __('main.learning_management') }}</li>

            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-book icons"></i>
                    <span>{{ __('main.courses_webinars') }}</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="#">{{ __('main.all_courses') }}</a></li>
                    <li><a class="nav-link" href="#">{{ __('main.categories') }}</a></li>
                </ul>
            </li>

            <li class="menu-header">{{ __('main.user_management') }}</li>

            <li class="nav-item dropdown">
                <a href="#" class="nav-link has-dropdown" data-toggle="dropdown">
                    <i class="fas fa-users icons"></i>
                    <span>{{ __('main.users_access') }}</span>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="nav-link" href="#">{{ __('main.all_users') }}</a></li>
                    <li><a class="nav-link" href="#">{{ __('main.roles') }}</a></li>
                    <li><a class="nav-link" href="#">{{ __('main.enrollments') }}</a></li>
                    <li><a class="nav-link" href="#">{{ __('main.waitlists') }}</a></li>
                </ul>
            </li>

            <li class="menu-header">{{ __('main.system') }}</li>

            <li>
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf
                </form>
                <a class="nav-link" href="#" onclick="document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt icons text-danger"></i>
                    <span class="text-danger">{{ __('main.logout') }}</span>
                </a>
            </li>

        </ul>
        <br><br><br>
    </aside>
</div>

<style>
    .main-sidebar .sidebar-menu li a { color: #000000 !important; font-weight: 500; }
    .main-sidebar .sidebar-menu li a .icons,
    .main-sidebar .sidebar-menu li a i { color: #000000 !important; font-size: 18px; margin-right: 12px; }
    
    .main-sidebar .sidebar-menu li.active > a {
        background: linear-gradient(to right, rgba(79, 70, 229, 0.15) 0%, transparent 100%) !important;
    }
    .main-sidebar .sidebar-menu li.active > a::before {
        content: ''; position: absolute; left: 0; top: 50%; transform: translateY(-50%);
        width: 4px !important; height: 30px !important; background-color: #4f46e5 !important;
        border-radius: 0 8px 8px 0 !important;
    }
</style>
