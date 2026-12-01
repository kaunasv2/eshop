@extends('layouts.app')

@section('title', __('store.create_title'))

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h4 mb-4">{{ __('store.create_title') }}</h1>

            <form method="POST" action="{{ route('products.store') }}" novalidate>
                @csrf

                @include('products._form')

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        {{ __('store.save_add_button') }}
                    </button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">
                        {{ __('store.back_button') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
