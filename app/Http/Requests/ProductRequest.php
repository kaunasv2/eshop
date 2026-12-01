<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Controllers\ProductController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'arrival_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'category' => ['required', 'string', Rule::in(ProductController::CATEGORIES)],
        ];
    }

    /**
     * Get custom attribute names for localized validation messages.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => __('store.field_title'),
            'description' => __('store.field_description'),
            'arrival_date' => __('store.field_arrival_date'),
            'location' => __('store.field_location'),
            'price' => __('store.field_price'),
            'stock' => __('store.field_stock'),
            'category' => __('store.field_category'),
        ];
    }
}
