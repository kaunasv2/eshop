<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('store.brand_name')) - {{ __('store.brand_name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark aqua-navbar mb-4">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold fs-4 me-lg-5" href="{{ route('products.index') }}">
            {{ __('store.brand_name') }}
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNavbar"
            aria-controls="mainNavbar"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}"
                        href="{{ route('products.index') }}"
                    >
                        {{ __('store.nav_all_products') }}
                    </a>
                </li>

                @foreach ($categories ?? \App\Http\Controllers\ProductController::CATEGORIES as $categoryKey)
                    <li class="nav-item">
                        <a
                            class="nav-link {{ request()->routeIs('products.category') && request()->route('category') === $categoryKey ? 'active' : '' }}"
                            href="{{ route('products.category', $categoryKey) }}"
                        >
                            {{ __('store.categories.' . $categoryKey) }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto mt-2 mt-lg-0">
                @auth
                    <span class="badge text-bg-light text-dark px-3 py-2" style="font-size: 0.9rem;">
                        {{ auth()->user()->name ?? auth()->user()->email }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm px-3 py-2 fw-semibold">
                            {{ __('auth.logout_button') }}
                        </button>
                    </form>
                @else
                    <span class="badge rounded-pill text-bg-info bg-opacity-25 text-white border border-info-subtle px-3 py-2" style="font-size: 0.9rem;">
                    {{ __('auth.guest_button') }}
                    </span>

                    <a class="btn btn-light btn-sm fw-semibold text-dark px-3 py-2" href="{{ route('login') }}">
                        {{ __('auth.login_button') }}
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="aqua-footer py-3">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <span>&copy; {{ date('Y') }} {{ __('store.brand_name') }}</span>
    </div>
</footer>

@stack('scripts')
</body>
</html>
