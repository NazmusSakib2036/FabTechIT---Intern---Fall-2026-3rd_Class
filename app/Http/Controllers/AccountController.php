<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('items')->take(5)->get();
        $totalOrders = $user->orders()->count();
        $totalSpent = (float) $user->orders()->where('status', '!=', 'cancelled')->sum('total');
        $wishlistCount = $user->wishlist?->items()->count() ?? 0;
        $defaultAddress = $user->defaultAddress();

        return view('account.dashboard', compact(
            'user',
            'recentOrders',
            'totalOrders',
            'totalSpent',
            'wishlistCount',
            'defaultAddress'
        ));
    }

    public function profile()
    {
        $user = Auth::user();
        $addresses = $user->addresses()->get();

        return view('account.profile', compact('user', 'addresses'));
    }

    public function updateProfile(Request $request, ImageService $imageService)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            $imageService->deletePublicImage($user->avatar);
            $validated['avatar'] = $imageService->storePublicImage($request->file('avatar'), 'avatars');
        }

        $user->update($validated);

        return back()->with('success', 'Your profile details have been updated.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Your password has been updated.');
    }

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            ...$validated,
            'is_default' => $isDefault,
        ]);

        return back()->with('success', 'Shipping address added.');
    }

    public function updateAddress(Request $request, Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:30'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $isDefault = $request->boolean('is_default');
        if ($isDefault) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update([
            ...$validated,
            'is_default' => $isDefault || $address->is_default,
        ]);

        return back()->with('success', 'Shipping address updated.');
    }

    public function destroyAddress(Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            $next = Auth::user()->addresses()->first();
            $next?->update(['is_default' => true]);
        }

        return back()->with('success', 'Shipping address deleted.');
    }

    public function setDefaultAddress(Address $address)
    {
        abort_unless($address->user_id === Auth::id(), 403);

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default shipping address updated.');
    }

    public function orders(Request $request)
    {
        $status = $request->query('status');

        $orders = Auth::user()->orders()
            ->with('items')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->paginate(10)
            ->withQueryString();

        return view('account.orders', compact('orders', 'status'));
    }

    public function orderDetails(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        $order->load(['items.product', 'statusHistories']);

        return view('account.order-details', compact('order'));
    }

    public function cancelOrder(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items.product');
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                    $item->product->decrement('sales_count', min($item->product->sales_count, $item->quantity));
                }
            }

            $order->update(['status' => 'cancelled']);
            OrderStatusHistory::create([
                'order_id' => $order->id,
                'status' => 'cancelled',
                'note' => 'Order cancelled by customer.',
                'changed_by' => Auth::id(),
            ]);
        });

        return back()->with('success', "Order {$order->order_number} has been cancelled.");
    }
}
