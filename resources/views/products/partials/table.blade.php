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
            @php
                $inStock = (int) $product->stock > 0;
            @endphp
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
                    <span class="d-inline-flex align-items-center gap-2 {{ $inStock ? 'fw-semibold text-dark' : 'text-muted' }}">
                        <span class="rounded-circle {{ $inStock ? 'bg-success' : 'bg-danger' }}" style="width: 8px; height: 8px;"></span>
                        {{ $inStock ? $product->stock . ' ' . __('store.stock_unit') : __('store.stock_empty') }}
                    </span>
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
                            data-confirm-title="{{ __('store.delete_confirm_title') }}"
                            data-confirm-text="{{ __('store.delete_confirm_text') }}"
                            data-confirm-yes="{{ __('store.delete_confirm_yes') }}"
                            data-confirm-cancel="{{ __('store.delete_confirm_cancel') }}"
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
