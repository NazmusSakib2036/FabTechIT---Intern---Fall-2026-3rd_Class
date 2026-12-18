<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart(false);
        $summary = $this->cartService->getSummary($cart);

        return view('store.cart', [
            'cart' => $cart,
            'summary' => $summary,
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $result = $this->cartService->addProduct($product, (int) ($validated['quantity'] ?? 1));

        if ($request->expectsJson()) {
            return response()->json($result, $result['ok'] ? 200 : 422);
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $result = $this->cartService->updateItemQuantity($cartItem, (int) $validated['quantity']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function remove(CartItem $cartItem)
    {
        $removed = $this->cartService->removeItem($cartItem);

        return back()->with($removed ? 'success' : 'error', $removed ? 'Item removed from cart.' : 'Unable to remove item.');
    }

    public function applyCoupon(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $result = $this->cartService->applyCoupon($validated['code']);

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function removeCoupon()
    {
        $this->cartService->removeCoupon();

        return back()->with('success', 'Coupon removed.');
    }
}
