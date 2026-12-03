@extends('layouts.app')

@section('title', __('store.category_title', ['category' => __('store.categories.' . $currentCategory)]))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold m-0">
                {{ __('store.categories.' . $currentCategory) }}
            </h1>
            <small class="text-muted">{{ __('store.category_descriptions.' . $currentCategory) }}</small>
        </div>

        @auth
            <a href="{{ route('products.create') }}" class="btn btn-aqua-create">
                + {{ __('store.add_button') }}
            </a>
        @endauth
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-info border-0 shadow-sm rounded-3">
            {{ __('store.category_empty') }}
        </div>
    @else
        <div class="table-responsive bg-white shadow-sm rounded-4 border">
            <table class="table table-hover align-middle mb-0">
                <thead>
                <tr>
                    <th class="ps-4">{{ __('store.field_title') }}</th>
                    <th>{{ __('store.field_category') }}</th>
                    <th>{{ __('store.field_arrival_date') }}</th>
                    <th>{{ __('store.field_location') }}</th>
                    <th>{{ __('store.field_price') }}</th>
                    <th>{{ __('store.field_stock') }}</th>
                    <th class="text-end pe-4">{{ __('store.view_button') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td class="ps-4 fw-semibold">
                            <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                                {{ $product->title }}
                            </a>
                        </td>
                        <td>
                            <span class="badge rounded-pill text-bg-info bg-opacity-25 text-dark border border-info-subtle">
                                {{ __('store.categories.' . $product->category) }}
                            </span>
                        </td>
                        <td class="text-muted">{{ optional($product->arrival_date)->format('Y-m-d') }}</td>
                        <td>{{ $product->location }}</td>
                        <td class="fw-semibold text-nowrap">{{ number_format((float) $product->price, 2) }} EUR</td>
                        <td>
                            @if ((int) $product->stock > 0)
                                <span class="d-inline-flex align-items-center gap-2 fw-semibold text-dark">
            <span class="rounded-circle bg-success" style="width: 8px; height: 8px;"></span>
            {{ $product->stock }} {{ __('store.stock_unit') }}
                        </span>
                            @else
                                <span class="d-inline-flex align-items-center gap-2 text-muted">
            <span class="rounded-circle bg-danger" style="width: 8px; height: 8px;"></span>
            {{ __('store.stock_empty') }}
                        </span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-primary btn-sm">
                                {{ __('store.view_button') }}
                            </a>

                            @auth
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">
                                    {{ __('store.edit_button') }}
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('products.destroy', $product) }}"
                                    class="d-inline delete-product-form"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                        {{ __('store.delete_button') }}
                                    </button>
                                </form>
                            @endauth
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.delete-product-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                if (window.Swal) {
                    window.Swal.fire({
                        title: @json(__('store.delete_confirm_title')),
                        text: @json(__('store.delete_confirm_text')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: @json(__('store.delete_confirm_yes')),
                        cancelButtonText: @json(__('store.delete_confirm_cancel'))
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                } else if (window.confirm(@json(__('store.delete_confirm_text')))) {
                    form.submit();
                }
            });
        });
    </script>
@endpush
