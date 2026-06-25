<div class="admin-header d-flex align-items-start justify-content-between bg-white pt-16 px-24 px-lg-28" style="box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <div class="d-flex cursor-pointer" data-toggle="sidebar">
        <i class="fas fa-bars icons text-dark" style="font-size: 24px; padding-top: 5px;"></i>
    </div>

    <div class="d-flex align-items-center justify-content-end flex-1 gap-16 pb-16">

        {{-- About System --}}
        <div class="about-system-select position-relative mr-4">
            <div class="d-flex-center size-32 rounded-8 cursor-pointer position-relative bg-gray-200">
                <i class="fas fa-info-circle text-gray-600"></i>
            </div>
            
            <div class="about-system-dropdown py-12" style="position: absolute; top: 100%; right: 0; min-width: 340px; max-width: 380px; background: #fff; border-radius: 24px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15); border: 1px solid #e9ecef; opacity: 0; visibility: hidden; transform: translateY(15px); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); z-index: 1050; top: 40px;">
                <div class="px-16 text-left">
                    <div class="d-flex align-items-center p-16 rounded-16" style="background: #4f46e5;">
                        <div class="d-flex-center size-56 bg-white rounded-circle shadow-sm font-weight-bold" style="color:#4f46e5; font-size: 20px;">
                            LMP
                        </div>
                        <div class="ml-12">
                            <h4 class="font-16 font-weight-bold text-white mb-0">Taawoni LMP V3.0</h4>
                            <span class="font-12 text-white" style="opacity: 0.75;">Laravel 11 Architecture</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-header__item-divider mr-4" style="height: 32px; width: 1px; background: #e5e7eb;"></div>

        {{-- User Info --}}
        <div class="navbar-auth-user">
            <div class="d-flex align-items-center cursor-pointer">
                <div class="navbar-auth-user__avatar is-panel-nav mr-4">
                    <div class="user-avatar bg-primary text-white d-flex-center rounded-circle" style="width: 44px; height: 44px; font-weight: bold; font-size: 18px;">
                        {{ substr(auth()->user()->full_name, 0, 1) }}
                    </div>
                </div>

                <div class="d-none d-lg-block ml-8 text-left">
                    <div class="navbar-auth-user__info font-14 text-dark font-weight-bold">{{ auth()->user()->full_name }}</div>
                    <span class="mt-4 text-gray-500 font-12">{{ auth()->user()->display_role }}</span>
                </div>

                <i class="fas fa-chevron-down text-dark ml-8" style="font-size: 14px;"></i>
            </div>

            <div class="navbar-auth-user__dropdown is-panel-nav">
                <div class="d-flex align-items-center m-4 rounded-10 bg-gray p-12">
                    <div class="dropdown__user-avatar position-relative">
                        <div class="user-avatar bg-primary text-white d-flex-center rounded-circle" style="width: 38px; height: 38px; font-weight: bold; font-size: 16px;">
                            {{ substr(auth()->user()->full_name, 0, 1) }}
                        </div>
                    </div>

                    <div class="ml-8 text-left">
                        <div class="font-14 font-weight-bold text-dark">{{ auth()->user()->full_name }}</div>
                        <span class="mt-4 text-gray-500 font-12">{{ auth()->user()->display_role }}</span>
                    </div>
                </div>

                <ul class="my-8 list-unstyled">
                    <li class="navbar-auth-user__dropdown-item">
                        <a href="{{ route('dashboard') }}" class="d-flex align-items-center w-100 px-16 py-8 bg-transparent text-dark">
                            <i class="fas fa-chart-line icons text-gray-500" style="font-size: 18px; width: 24px; text-align: center;"></i>
                            <span class="ml-8">{{ __('main.dashboard') }}</span>
                        </a>
                    </li>

                    <li class="navbar-auth-user__dropdown-item">
                        <a href="#" class="d-flex align-items-center w-100 px-16 py-8 bg-transparent text-dark">
                            <i class="fas fa-user icons text-gray-500" style="font-size: 18px; width: 24px; text-align: center;"></i>
                            <span class="ml-8">{{ __('main.profile') }}</span>
                        </a>
                    </li>

                    <li class="navbar-auth-user__dropdown-item">
                        <a href="#" class="d-flex align-items-center w-100 px-16 py-8 bg-transparent text-dark">
                            <i class="fas fa-cog icons text-gray-500" style="font-size: 18px; width: 24px; text-align: center;"></i>
                            <span class="ml-8">{{ __('main.settings') }}</span>
                        </a>
                    </li>

                    <li class="navbar-auth-user__dropdown-item">
                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();" class="d-flex align-items-center w-100 px-16 py-8 bg-transparent">
                            <i class="fas fa-sign-out-alt icons text-danger" style="font-size: 18px; width: 24px; text-align: center;"></i>
                            <span class="ml-8 text-danger">{{ __('main.log_out') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .about-system-select:hover .about-system-dropdown { opacity: 1 !important; visibility: visible !important; transform: translateY(0) !important; }
    
    .navbar-auth-user { position: relative; }
    .navbar-auth-user__dropdown {
        position: absolute;
        top: 100%;
        right: 0;
        min-width: 260px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        border: 1px solid #e9ecef;
        opacity: 0;
        visibility: hidden;
        transform: translateY(15px);
        transition: all 0.3s ease;
        z-index: 1050;
        padding-bottom: 8px;
    }
    .navbar-auth-user:hover .navbar-auth-user__dropdown {
        opacity: 1;
        visibility: visible;
        transform: translateY(5px);
    }
    .navbar-auth-user__dropdown-item a:hover {
        background-color: #f8f9fa !important;
        border-radius: 8px;
    }
    .navbar-auth-user__dropdown-item {
        padding: 0 8px;
    }
</style>
