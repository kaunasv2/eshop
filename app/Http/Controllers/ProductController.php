<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Allowed product catalog categories.
     *
     * @var array<int, string>
     */
    public const CATEGORIES = [
        'fish',
        'plants',
        'equipment',
        'food',
    ];

    /**
     * Display a listing of aquarium products.
     */
    public function index(): View
    {
        $products = Product::orderByDesc('created_at')->get();

        return view('products.index', [
            'products' => $products,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Display products filtered by a specific category page.
     */
    public function category(string $category): View
    {
        abort_unless(in_array($category, self::CATEGORIES, true), 404);

        $products = Product::query()
            ->where('category', $category)
            ->orderByDesc('created_at')
            ->get();

        return view('products.category', [
            'products' => $products,
            'currentCategory' => $category,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Display a single product for guests and administrators.
     */
    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        return view('products.create', [
            'product' => new Product(),
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(ProductRequest $request): RedirectResponse
    {
        Product::create($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', __('store.created_message'));
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Update the specified product in storage.
     */
    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', __('store.updated_message'));
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('status', __('store.deleted_message'));
    }
}
