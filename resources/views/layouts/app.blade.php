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

        <div class="d-flex align-items-center gap-2">
            <a class="btn btn-outline-light btn-sm" href="{{ route('products.index') }}">
                {{ __('store.nav_products') }}
            </a>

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
