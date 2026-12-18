<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class CartService
{
    public function getCart(bool $create = false): ?Cart
    {
        if (Auth::check()) {
            $user = Auth::user();
            $cart = Cart::with('items.product.primaryImage')->where('user_id', $user->id)->first();

            if (! $cart && $create) {
                $cart = Cart::create(['user_id' => $user->id]);
                $cart->setRelation('items', collect());
            }

            return $cart;
        }

        $sessionId = session()->getId();
        $cart = Cart::with('items.product.primaryImage')->where('session_id', $sessionId)->first();

        if (! $cart && $create) {
            $cart = Cart::create(['session_id' => $sessionId]);
            $cart->setRelation('items', collect());
        }

        return $cart;
    }

    public function mergeSessionCartToUser(User $user, string $previousSessionId): void
    {
        $guestCart = Cart::with('items')->where('session_id', $previousSessionId)->first();
        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $guestItem) {
            $product = Product::active()->find($guestItem->product_id);
            if (! $product || $product->stock < 1) {
                continue;
            }

            $existing = $userCart->items()->where('product_id', $product->id)->first();
            $newQty = min($product->stock, ($existing?->quantity ?? 0) + $guestItem->quantity);

            if ($existing) {
                $existing->update(['quantity' => $newQty]);
            } else {
                $userCart->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $newQty,
                ]);
            }
        }

        if ($guestCart->coupon_code && ! $userCart->coupon_code) {
            $userCart->update(['coupon_code' => $guestCart->coupon_code]);
        }

        $guestCart->delete();
    }

    public function addProduct(Product $product, int $quantity = 1): array
    {
        if (! $product->is_active) {
            return ['ok' => false, 'message' => 'This product is currently unavailable.'];
        }

        if ($product->stock < 1) {
            return ['ok' => false, 'message' => 'This product is currently out of stock.'];
        }

        $cart = $this->getCart(true);
        $item = $cart->items()->where('product_id', $product->id)->first();
        $desiredQty = ($item?->quantity ?? 0) + $quantity;

        if ($desiredQty > $product->stock) {
            return ['ok' => false, 'message' => "Only {$product->stock} unit(s) available in stock."];
        }

        if ($item) {
            $item->update(['quantity' => $desiredQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $desiredQty,
            ]);
        }

        $cart->load('items.product.primaryImage');

        return [
            'ok' => true,
            'message' => "{$product->name} added to your cart.",
            'cart_count' => $cart->totalItems(),
        ];
    }

    public function updateItemQuantity(CartItem $item, int $quantity): array
    {
        $cart = $this->getCart(false);
        if (! $cart || $item->cart_id !== $cart->id) {
            return ['ok' => false, 'message' => 'Cart item not found.'];
        }

        if ($quantity < 1) {
            $item->delete();

            return ['ok' => true, 'message' => 'Item removed from cart.'];
        }

        $product = $item->product;
        if (! $product || ! $product->is_active) {
            $item->delete();

            return ['ok' => false, 'message' => 'Product is no longer available and was removed.'];
        }

        if ($quantity > $product->stock) {
            return ['ok' => false, 'message' => "Only {$product->stock} unit(s) available for {$product->name}."];
        }

        $item->update(['quantity' => $quantity]);

        return ['ok' => true, 'message' => 'Cart updated.'];
    }

    public function removeItem(CartItem $item): bool
    {
        $cart = $this->getCart(false);
        if (! $cart || $item->cart_id !== $cart->id) {
            return false;
        }

        $item->delete();

        return true;
    }

    public function applyCoupon(string $code): array
    {
        $cart = $this->getCart(false);
        if (! $cart || $cart->items->isEmpty()) {
            return ['ok' => false, 'message' => 'Your cart is empty.'];
        }

        $coupon = Coupon::whereRaw('UPPER(code) = ?', [strtoupper(trim($code))])->first();
        if (! $coupon) {
            return ['ok' => false, 'message' => 'Invalid coupon code.'];
        }

        $summary = $this->getSummary($cart);
        if ($error = $coupon->validationError($summary['subtotal'])) {
            return ['ok' => false, 'message' => $error];
        }

        $cart->update(['coupon_code' => $coupon->code]);

        return ['ok' => true, 'message' => "Coupon {$coupon->code} applied!"];
    }

    public function removeCoupon(): void
    {
        $cart = $this->getCart(false);
        if ($cart) {
            $cart->update(['coupon_code' => null]);
        }
    }

    public function getSummary(?Cart $cart = null): array
    {
        $cart ??= $this->getCart(false);

        $freeShippingThreshold = (float) Setting::getValue('free_shipping_threshold', 150);
        $baseShippingFee = (float) Setting::getValue('shipping_fee', 12);
        $taxRate = (float) Setting::getValue('tax_rate', 5);

        if (! $cart) {
            return [
                'items' => collect(),
                'item_count' => 0,
                'subtotal' => 0.0,
                'discount' => 0.0,
                'shipping' => 0.0,
                'tax' => 0.0,
                'total' => 0.0,
                'coupon' => null,
                'free_shipping_threshold' => $freeShippingThreshold,
                'remaining_for_free_shipping' => $freeShippingThreshold,
            ];
        }

        $cart->loadMissing('items.product.primaryImage', 'items.product.category');
        $items = $cart->items->filter(fn (CartItem $item) => $item->product && $item->product->is_active);
        $subtotal = round((float) $items->sum(fn (CartItem $item) => (float) $item->product->price * $item->quantity), 2);
        $itemCount = (int) $items->sum('quantity');

        $coupon = null;
        $discount = 0.0;
        if ($cart->coupon_code && $subtotal > 0) {
            $candidate = Coupon::where('code', $cart->coupon_code)->first();
            if ($candidate && $candidate->validationError($subtotal) === null) {
                $coupon = $candidate;
                $discount = $candidate->calculateDiscount($subtotal);
            } else {
                $cart->update(['coupon_code' => null]);
            }
        }

        $afterDiscount = max(0, round($subtotal - $discount, 2));
        $shipping = $itemCount === 0
            ? 0.0
            : ($afterDiscount >= $freeShippingThreshold ? 0.0 : $baseShippingFee);
        $tax = $itemCount === 0 ? 0.0 : round($afterDiscount * ($taxRate / 100), 2);
        $total = round($afterDiscount + $shipping + $tax, 2);

        return [
            'items' => $items,
            'item_count' => $itemCount,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total,
            'coupon' => $coupon,
            'free_shipping_threshold' => $freeShippingThreshold,
            'remaining_for_free_shipping' => max(0, round($freeShippingThreshold - $afterDiscount, 2)),
        ];
    }
}
