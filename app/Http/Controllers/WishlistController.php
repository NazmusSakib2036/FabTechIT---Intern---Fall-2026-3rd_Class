<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use App\Models\WishlistItem;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);
        $wishlist->load('items.product.primaryImage', 'items.product.images', 'items.product.category');

        return view('store.wishlist', compact('wishlist'));
    }

    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::active()->findOrFail($validated['product_id']);
        $wishlist = Wishlist::firstOrCreate(['user_id' => Auth::id()]);

        $existing = $wishlist->items()->where('product_id', $product->id)->first();
        if ($existing) {
            $existing->delete();
            $added = false;
            $message = "{$product->name} removed from wishlist.";
        } else {
            $wishlist->items()->create(['product_id' => $product->id]);
            $added = true;
            $message = "{$product->name} saved to wishlist.";
        }

        $count = $wishlist->items()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'added' => $added,
                'wishlist_count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(WishlistItem $wishlistItem)
    {
        $wishlist = Auth::user()->wishlist;
        if (! $wishlist || $wishlistItem->wishlist_id !== $wishlist->id) {
            abort(403);
        }

        $wishlistItem->delete();

        return back()->with('success', 'Removed from your wishlist.');
    }

    public function moveToCart(WishlistItem $wishlistItem, CartService $cartService)
    {
        $wishlist = Auth::user()->wishlist;
        if (! $wishlist || $wishlistItem->wishlist_id !== $wishlist->id) {
            abort(403);
        }

        $product = $wishlistItem->product;
        if (! $product) {
            $wishlistItem->delete();

            return back()->with('error', 'Product no longer exists.');
        }

        $result = $cartService->addProduct($product, 1);
        if ($result['ok']) {
            $wishlistItem->delete();
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
