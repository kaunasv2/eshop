@extends('layouts.app')

@section('title', __('store.category_title', ['category' => __('store.categories.' . $currentCategory)]))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 m-0">
            {{ __('store.category_title', ['category' => __('store.categories.' . $currentCategory)]) }}
        </h1>

        @auth
            <a href="{{ route('products.create') }}" class="btn btn-success">
                {{ __('store.add_button') }}
            </a>
        @endauth
    </div>

    @if ($products->isEmpty())
        <div class="alert alert-info">
            {{ __('store.category_empty') }}
        </div>
    @else
        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                <tr>
                    <th>{{ __('store.field_title') }}</th>
                    <th>{{ __('store.field_category') }}</th>
                    <th>{{ __('store.field_arrival_date') }}</th>
                    <th>{{ __('store.field_location') }}</th>
                    <th>{{ __('store.field_price') }}</th>
                    <th>{{ __('store.field_stock') }}</th>
                    <th class="text-end">{{ __('store.view_button') }}</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->title }}</td>
                        <td>{{ __('store.categories.' . $product->category) }}</td>
                        <td>{{ optional($product->arrival_date)->format('Y-m-d') }}</td>
                        <td>{{ $product->location }}</td>
                        <td>{{ number_format((float) $product->price, 2) }} EUR</td>
                        <td>{{ $product->stock }}</td>
                        <td class="text-end">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-info btn-sm text-white">
                                {{ __('store.view_button') }}
                            </a>

                            @auth
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">
                                    {{ __('store.edit_button') }}
                                </a>

                                <form
                                    method="POST"
                                    action="{{ route('products.destroy', $product) }}"
                                    class="d-inline delete-product-form"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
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
