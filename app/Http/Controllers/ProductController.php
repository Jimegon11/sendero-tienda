<?php

namespace App\Http\Controllers;

use App\Models\Analytic;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    private const SORTS = [
        'name' => ['name', 'asc'],
        'price_asc' => ['price_cents', 'asc'],
        'price_desc' => ['price_cents', 'desc'],
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:100'],
            'max_price' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', Rule::in(array_keys(self::SORTS))],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = $filters['q'] ?? null;
        $category = $filters['category'] ?? null;
        $maxPrice = $filters['max_price'] ?? null;
        $inStock = $filters['in_stock'] ?? false;
        [$sort, $direction] = self::SORTS[$filters['sort'] ?? 'name'];

        $products = Product::query()
            ->when(filled($search), fn (Builder $query) => $query->where(
                fn (Builder $query) => $query->whereLike('name', "%{$search}%")->orWhereLike('description', "%{$search}%")
            ))
            ->when(filled($category), fn (Builder $query) => $query->where('category', $category))
            ->when($maxPrice !== null, fn (Builder $query) => $query->where('price_cents', '<=', $maxPrice * 100))
            ->when($inStock, fn (Builder $query) => $query->where('stock', '>', 0))
            ->orderBy($sort, $direction)->orderBy('id')
            ->paginate(12)->withQueryString();

        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');

        $properties = [
            'searched' => filled($search),
            'category' => $categories->containsStrict($category) ? $category : null,
            'max_price' => $maxPrice,
            'in_stock' => (bool) $inStock,
            'sort' => $filters['sort'] ?? 'name',
            'page' => $products->currentPage(),
            'results' => $products->total(),
        ];

        DB::transaction(function () use ($request, $products, $properties, $category, $maxPrice, $inStock) {
            Analytic::record($request, 'catalog_viewed', properties: $properties);

            if ($properties['searched'] || filled($category) || $maxPrice !== null || $inStock || $properties['sort'] !== 'name') {
                Analytic::record($request, 'catalog_filtered', properties: $properties);
            }

            foreach ($products as $product) {
                Analytic::record($request, 'product_impression', $product->id, ['page' => $products->currentPage()]);
            }
        }, 3);

        return view('products.index', compact('products', 'categories', 'filters'));
    }

    public function show(Request $request, Product $product): View
    {
        Analytic::record($request, 'product_viewed', $product->id);

        return view('products.show', compact('product'));
    }
}
