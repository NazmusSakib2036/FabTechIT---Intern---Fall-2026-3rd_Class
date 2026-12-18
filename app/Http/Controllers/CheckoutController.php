<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index()
    {
        $cart = $this->cartService->getCart(false);
        $summary = $this->cartService->getSummary($cart);

        if ($summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping cart is empty. Add items before checking out.');
        }

        $user = Auth::user();
        $addresses = $user->addresses()->get();
        $defaultAddress = $user->defaultAddress();

        return view('store.checkout', compact('summary', 'addresses', 'defaultAddress', 'user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $cart = $this->cartService->getCart(false);
        $summary = $this->cartService->getSummary($cart);

        if (! $cart || $summary['items']->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $validated = $request->validate([
            'saved_address_id' => ['nullable', 'integer', Rule::exists('addresses', 'id')->where('user_id', $user->id)],
            'shipping_name' => ['required_without:saved_address_id', 'nullable', 'string', 'max:120'],
            'shipping_email' => ['required', 'email', 'max:160'],
            'shipping_phone' => ['required_without:saved_address_id', 'nullable', 'string', 'max:30'],
            'shipping_address_line_1' => ['required_without:saved_address_id', 'nullable', 'string', 'max:255'],
            'shipping_address_line_2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required_without:saved_address_id', 'nullable', 'string', 'max:100'],
            'shipping_state' => ['nullable', 'string', 'max:100'],
            'shipping_postal_code' => ['required_without:saved_address_id', 'nullable', 'string', 'max:30'],
            'shipping_country' => ['required_without:saved_address_id', 'nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(['cod', 'card', 'bank_transfer'])],
            'notes' => ['nullable', 'string', 'max:1000'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        if (! empty($validated['saved_address_id'])) {
            $address = Address::where('user_id', $user->id)->findOrFail($validated['saved_address_id']);
            $shipping = [
                'shipping_name' => $address->full_name,
                'shipping_phone' => $address->phone,
                'shipping_address_line_1' => $address->address_line_1,
                'shipping_address_line_2' => $address->address_line_2,
                'shipping_city' => $address->city,
                'shipping_state' => $address->state,
                'shipping_postal_code' => $address->postal_code,
                'shipping_country' => $address->country,
            ];
        } else {
            $shipping = [
                'shipping_name' => $validated['shipping_name'],
                'shipping_phone' => $validated['shipping_phone'],
                'shipping_address_line_1' => $validated['shipping_address_line_1'],
                'shipping_address_line_2' => $validated['shipping_address_line_2'] ?? null,
                'shipping_city' => $validated['shipping_city'],
                'shipping_state' => $validated['shipping_state'] ?? null,
                'shipping_postal_code' => $validated['shipping_postal_code'],
                'shipping_country' => $validated['shipping_country'] ?? 'United States',
            ];

            if ($request->boolean('save_address')) {
                $hasDefault = $user->addresses()->where('is_default', true)->exists();
                $user->addresses()->create([
                    'label' => 'Saved Checkout',
                    'full_name' => $shipping['shipping_name'],
                    'phone' => $shipping['shipping_phone'],
                    'address_line_1' => $shipping['shipping_address_line_1'],
                    'address_line_2' => $shipping['shipping_address_line_2'],
                    'city' => $shipping['shipping_city'],
                    'state' => $shipping['shipping_state'],
                    'postal_code' => $shipping['shipping_postal_code'],
                    'country' => $shipping['shipping_country'],
                    'is_default' => ! $hasDefault,
                ]);
            }
        }

        try {
            $order = DB::transaction(function () use ($user, $cart, $summary, $validated, $shipping) {
                $lockedItems = [];
                foreach ($summary['items'] as $cartItem) {
                    $product = Product::where('id', $cartItem->product_id)->lockForUpdate()->first();
                    if (! $product || ! $product->is_active) {
                        throw new \RuntimeException("{$cartItem->product->name} is no longer available.");
                    }
                    if ($product->stock < $cartItem->quantity) {
                        throw new \RuntimeException("Insufficient stock for {$product->name}. Only {$product->stock} remaining.");
                    }
                    $lockedItems[] = ['product' => $product, 'qty' => $cartItem->quantity];
                }

                $coupon = $summary['coupon'];
                if ($coupon) {
                    $lockedCoupon = Coupon::where('id', $coupon->id)->lockForUpdate()->first();
                    if ($lockedCoupon && $lockedCoupon->validationError($summary['subtotal']) === null) {
                        $lockedCoupon->increment('used_count');
                    }
                }

                $orderNumber = 'AUR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'payment_status' => $validated['payment_method'] === 'card' ? 'paid' : 'pending',
                    'payment_method' => $validated['payment_method'],
                    'subtotal' => $summary['subtotal'],
                    'discount_amount' => $summary['discount'],
                    'shipping_amount' => $summary['shipping'],
                    'tax_amount' => $summary['tax'],
                    'total' => $summary['total'],
                    'coupon_code' => $coupon?->code,
                    'shipping_email' => $validated['shipping_email'],
                    'notes' => $validated['notes'] ?? null,
                    ...$shipping,
                ]);

                foreach ($lockedItems as $entry) {
                    /** @var Product $product */
                    $product = $entry['product'];
                    $qty = $entry['qty'];

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'product_image' => $product->primaryImage?->image_path,
                        'unit_price' => $product->price,
                        'quantity' => $qty,
                        'total_price' => round((float) $product->price * $qty, 2),
                    ]);

                    $product->decrement('stock', $qty);
                    $product->increment('sales_count', $qty);
                }

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => 'pending',
                    'note' => 'Order placed successfully.',
                    'changed_by' => $user->id,
                ]);

                $cart->items()->delete();
                $cart->update(['coupon_code' => null]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('checkout.success', $order)
            ->with('success', 'Thank you! Your order has been confirmed.');
    }

    public function success(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load('items');

        return view('store.order-success', compact('order'));
    }
}
