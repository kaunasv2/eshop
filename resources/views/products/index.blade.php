@extends('layouts.app')

@section('title', __('store.list_title'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 fw-bold m-0">{{ __('store.list_title') }}</h1>

        @auth
            <a href="{{ route('products.create') }}" class="btn btn-aqua-create">
                + {{ __('store.add_button') }}
            </a>
        @endauth
    </div>

    @include('products.partials.table', ['products' => $products])
@endsection

@include('products.partials.delete_script')
