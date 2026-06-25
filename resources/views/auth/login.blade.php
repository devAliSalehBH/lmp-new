<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login | Taawoni LMP</title>

    <!-- General CSS File -->
    <link rel="stylesheet" href="/assets/default/vendors/simplebar/simplebar.css">
    <link rel="stylesheet" href="/assets/design_1/css/app.min.css">
    <link rel="stylesheet" href="/assets/admin/css/extra.min.css">

</head>

<body class="bg-gray light-mode">

<div id="app">
    <div class="admin-auth-pages">
        <div class="admin-auth-pages__bg bg-gray-100">
            <!-- Background Image if needed -->
        </div>

        <div class="admin-auth-pages__contents px-16 px-lg-0">
            <div class="content-box position-relative w-100">
                <div class="content-box__mask"></div>

                <div class="position-relative z-index-2 bg-white py-32 px-16 rounded-24">
                    <div class="d-flex-center flex-column text-center">
                        <div class="content-box__logo">
                            <!-- Logo Placeholder -->
                            <h2 style="color: #4f46e5; font-weight: bold; margin-bottom: 0;">LMP System</h2>
                        </div>

                        <h1 class="font-24 mt-16">{{ __('main.welcome_back') }}</h1>
                        <p class="font-12 text-gray-500 mt-8">{{ __('main.login_to_manage') }}</p>

                    </div>

                    <form method="POST" action="{{ route('login') }}" class="mt-28" novalidate="">
                        @csrf

                        <div class="form-group">
                            <label class="form-group-label bg-white">{{ __('main.email') }}</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-white @error('email') is-invalid @enderror">

                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="form-group position-relative">
                            <label class="form-group-label bg-white">{{ __('main.password') }}</label>
                            <input name="password" type="password" class="form-control bg-white @error('password') is-invalid @enderror">

                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="custom-control custom-checkbox mt-20">
                            <input type="checkbox" name="remember" id="rememberSwitch" class="custom-control-input">
                            <label class="custom-control__label cursor-pointer" for="rememberSwitch">{{ __('main.remember_me') }}</label>
                        </div>

                        <button type="submit" class="btn btn-primary btn-xlg btn-block mt-16">{{ __('main.login') }}</button>
                    </form>

                    <div class="d-flex-center flex-column mt-20">
                        <a href="#" class="text-dark">{{ __('main.forget_password') }}</a>
                    </div>

                </div>
            </div>
        </div>

        <div class="admin-auth-pages__footer d-flex flex-column flex-lg-row align-items-lg-center justify-content-lg-between bg-white px-24 py-14">
            <div class="d-flex align-items-center">
                <div class="d-flex-center size-48 rounded-12 bg-gray-200">
                    <i class="fas fa-info-circle text-gray-400"></i>
                </div>
                <div class="ml-8">
                    <h5 class="font-16">Taawoni LMP</h5>
                    <a href="https://taawoni.com" class="font-12 text-gray-500 mt-4">{{ __('main.all_rights_reserved') }}</a>
                </div>
            </div>

            <div class="d-flex align-items-center gap-24 mt-16 mt-lg-0">
                <a href="#" class="font-12 text-gray-500 ">{{ __('main.home') }}</a>
                <a href="#" class="font-12 text-gray-500 ">{{ __('main.courses') }}</a>
                <a href="#" class="font-12 text-gray-500 ">{{ __('main.contact_us') }}</a>
            </div>

        </div>
    </div>
</div>

<script type="text/javascript" src="/assets/design_1/js/app.min.js"></script>
<script type="text/javascript" src="/assets/default/vendors/simplebar/simplebar.min.js"></script>
<script defer src="/assets/design_1/js/parts/content_delete.min.js"></script>

</body>
</html>
