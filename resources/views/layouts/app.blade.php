<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('store.brand_name')) - {{ __('store.brand_name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('products.index') }}">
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
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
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

            <div class="d-flex align-items-center gap-2">
                @auth
                    <a class="btn btn-success btn-sm" href="{{ route('products.create') }}">
                        {{ __('store.nav_create') }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="d-inline m-0">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-sm">
                            {{ __('auth.logout_button') }}
                        </button>
                    </form>
                @else
                    <a class="btn btn-primary btn-sm" href="{{ route('login') }}">
                        {{ __('auth.nav_login') }}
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

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
