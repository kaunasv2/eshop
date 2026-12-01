@extends('layouts.app')

@section('title', __('store.show_title'))

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-3">{{ $product->title }}</h1>

            <p class="mb-3">{{ $product->description }}</p>

            <ul class="list-group list-group-flush mb-4">
                <li class="list-group-item">
                    <strong>{{ __('store.field_category') }}:</strong>
                    {{ __('store.categories.' . $product->category) }}
                </li>
                <li class="list-group-item">
                    <strong>{{ __('store.field_arrival_date') }}:</strong>
                    {{ optional($product->arrival_date)->format('Y-m-d') }}
                </li>
                <li class="list-group-item">
                    <strong>{{ __('store.field_location') }}:</strong>
                    {{ $product->location }}
                </li>
                <li class="list-group-item">
                    <strong>{{ __('store.field_price') }}:</strong>
                    {{ number_format((float) $product->price, 2) }} EUR
                </li>
                <li class="list-group-item">
                    <strong>{{ __('store.field_stock') }}:</strong>
                    {{ $product->stock }}
                </li>
            </ul>

            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                {{ __('store.back_button') }}
            </a>
        </div>
    </div>
@endsection
