<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StorefrontController extends Controller
{
    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();

        $categories = Category::where('is_active', true)
            ->withCount(['activeProducts as products_count'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::active()
            ->featured()
            ->with(['category', 'primaryImage', 'images'])
            ->latest()
            ->take(8)
            ->get();

        $newArrivals = Product::active()
            ->with(['category', 'primaryImage', 'images'])
            ->latest()
            ->take(4)
            ->get();

        $bestSellers = Product::active()
            ->with(['category', 'primaryImage', 'images'])
            ->orderByDesc('sales_count')
            ->take(4)
            ->get();

        return view('store.home', compact(
            'banners',
            'categories',
            'featuredProducts',
            'newArrivals',
            'bestSellers'
        ));
    }

    public function shop(Request $request)
    {
        return $this->renderCatalog($request);
    }

    public function categories()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['activeProducts as products_count'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('store.categories', compact('categories'));
    }

    public function category(Request $request, string $slug)
    {
        $activeCategory = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();

        return $this->renderCatalog($request, $activeCategory);
    }

    public function search(Request $request)
    {
        $queryTerm = trim((string) $request->query('q', ''));

        return $this->renderCatalog($request, null, $queryTerm, true);
    }

    private function renderCatalog(
        Request $request,
        ?Category $activeCategory = null,
        ?string $searchTerm = null,
        bool $isSearchPage = false
    ) {
        $q = $searchTerm ?? trim((string) $request->query('q', ''));
        $categorySlug = $activeCategory?->slug ?? $request->query('category');
        $minPrice = $request->filled('min_price') ? (float) $request->query('min_price') : null;
        $maxPrice = $request->filled('max_price') ? (float) $request->query('max_price') : null;
        $inStock = $request->boolean('in_stock');
        $sort = (string) $request->query('sort', 'newest');

        $query = Product::active()->with(['category', 'primaryImage', 'images']);

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('short_description', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%")
                    ->orWhereHas('category', fn ($catQ) => $catQ->where('name', 'like', "%{$q}%"));
            });
        }

        if ($categorySlug) {
            $activeCategory ??= Category::where('slug', $categorySlug)->where('is_active', true)->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }

        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }

        if ($inStock) {
            $query->where('stock', '>', 0);
        }

        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'bestselling' => $query->orderByDesc('sales_count')->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)
            ->withCount(['activeProducts as products_count'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $viewName = $isSearchPage ? 'store.search' : 'store.shop';

        return view($viewName, [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'searchTerm' => $q,
            'sort' => $sort,
            'minPrice' => $minPrice,
            'maxPrice' => $maxPrice,
            'inStock' => $inStock,
        ]);
    }

    public function product(string $slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with(['category', 'images'])
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->where('id', '!=', $product->id)
            ->when($product->category_id, fn ($q) => $q->where('category_id', $product->category_id))
            ->with(['category', 'primaryImage', 'images'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        $inWishlist = false;
        if (Auth::check()) {
            $wishlist = Auth::user()->wishlist;
            if ($wishlist) {
                $inWishlist = $wishlist->items()->where('product_id', $product->id)->exists();
            }
        }

        return view('store.product', compact('product', 'relatedProducts', 'inWishlist'));
    }

    public function about()
    {
        $stats = [
            'products' => Product::active()->count(),
            'categories' => Category::where('is_active', true)->count(),
        ];

        return view('store.about', compact('stats'));
    }

    public function contact()
    {
        return view('store.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        return back()->with('success', 'Thank you for reaching out. Our concierge team will respond within 24 hours.');
    }
}
