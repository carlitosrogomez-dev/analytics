<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request): View
    {
        $categories = Category::query()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => $request->query('category'),
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'in_stock' => $request->boolean('in_stock'),
            'featured' => $request->boolean('featured'),
            'sort' => $request->query('sort', 'latest'),
        ];

        $query = Product::query()
            ->with('category')
            ->active();

        if ($filters['q'] !== '') {
            $term = $filters['q'];
            $query->where(function ($sub) use ($term): void {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            });
        }

        if (! empty($filters['category'])) {
            $categoryParam = $filters['category'];
            $query->whereHas('category', function ($q) use ($categoryParam): void {
                if (is_numeric($categoryParam)) {
                    $q->where('id', (int) $categoryParam);
                } else {
                    $q->where('slug', $categoryParam);
                }
            });
        }

        if ($filters['min_price'] !== null && $filters['min_price'] !== '') {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if ($filters['max_price'] !== null && $filters['max_price'] !== '') {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if ($filters['in_stock']) {
            $query->where('stock', '>', 0);
        }

        if ($filters['featured']) {
            $query->where('featured', true);
        }

        match ($filters['sort']) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name_asc' => $query->orderBy('name', 'asc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $hasActiveFilter = $filters['q'] !== ''
            || ! empty($filters['category'])
            || ($filters['min_price'] !== null && $filters['min_price'] !== '')
            || ($filters['max_price'] !== null && $filters['max_price'] !== '')
            || $filters['in_stock']
            || $filters['featured'];

        if ($hasActiveFilter) {
            $this->analytics->trackCatalogSearch($filters, $products->total());
        }

        foreach ($products as $index => $product) {
            $this->analytics->trackProductImpression(
                product: $product,
                position: $index + 1,
                source: $hasActiveFilter ? 'search_results' : 'catalog',
            );
        }

        return view('products.index', compact('products', 'categories', 'filters'));
    }

    public function show(Product $product): View
    {
        if (! $product->is_active && ! auth()->user()?->is_admin) {
            abort(404);
        }

        $product->load('category');

        $this->analytics->trackProductView($product);

        $relatedProducts = Product::query()
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}
