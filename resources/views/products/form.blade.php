@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="mb-3">
    <label for="title" class="form-label">{{ __('store.field_title') }}</label>
    <input
        id="title"
        type="text"
        name="title"
        value="{{ old('title', $product->title) }}"
        class="form-control @error('title') is-invalid @enderror"
    >
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('store.field_description') }}</label>
    <textarea
        id="description"
        name="description"
        rows="4"
        class="form-control @error('description') is-invalid @enderror"
    >{{ old('description', $product->description) }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="arrival_date" class="form-label">{{ __('store.field_arrival_date') }}</label>
        <input
            id="arrival_date"
            type="date"
            name="arrival_date"
            value="{{ old('arrival_date', optional($product->arrival_date)->format('Y-m-d')) }}"
            class="form-control @error('arrival_date') is-invalid @enderror"
        >
    </div>

    <div class="col-md-6 mb-3">
        <label for="category" class="form-label">{{ __('store.field_category') }}</label>
        @php($selectedCategory = old('category', $product->category))
        <select
            id="category"
            name="category"
            class="form-select @error('category') is-invalid @enderror"
        >
            <option value="">--</option>
            @foreach ($categories ?? \App\Http\Controllers\ProductController::CATEGORIES as $categoryKey)
                <option value="{{ $categoryKey }}" @selected($selectedCategory === $categoryKey)>
                    {{ __('store.categories.' . $categoryKey) }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="location" class="form-label">{{ __('store.field_location') }}</label>
        <input
            id="location"
            type="text"
            name="location"
            value="{{ old('location', $product->location) }}"
            class="form-control @error('location') is-invalid @enderror"
        >
    </div>

    <div class="col-md-4 mb-3">
        <label for="price" class="form-label">{{ __('store.field_price') }}</label>
        <input
            id="price"
            type="number"
            step="0.01"
            min="0.01"
            name="price"
            value="{{ old('price', $product->price) }}"
            class="form-control @error('price') is-invalid @enderror"
        >
    </div>

    <div class="col-md-4 mb-3">
        <label for="stock" class="form-label">{{ __('store.field_stock') }}</label>
        <input
            id="stock"
            type="number"
            min="0"
            name="stock"
            value="{{ old('stock', $product->stock ?? 0) }}"
            class="form-control @error('stock') is-invalid @enderror"
        >
    </div>
</div>
