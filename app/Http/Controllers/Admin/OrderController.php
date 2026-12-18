<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');

        $orders = Order::with(['user', 'items'])
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('order_number', 'like', "%{$search}%")
                    ->orWhere('shipping_name', 'like', "%{$search}%")
                    ->orWhere('shipping_email', 'like', "%{$search}%");
            }))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($paymentStatus, fn ($q) => $q->where('payment_status', $paymentStatus))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'search', 'status', 'paymentStatus'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'statusHistories.actor']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                $order->load('items.product');
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                        $item->product->decrement('sales_count', min($item->product->sales_count, $item->quantity));
                    }
                }
            }

            $order->update([
                'status' => $newStatus,
                'payment_status' => $validated['payment_status'],
            ]);

            if ($oldStatus !== $newStatus || ! empty($validated['note'])) {
                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'status' => $newStatus,
                    'note' => $validated['note'] ?: ('Status updated to ' . Order::STATUSES[$newStatus] . '.'),
                    'changed_by' => Auth::id(),
                ]);
            }
        });

        return back()->with('success', "Order {$order->order_number} updated.");
    }
}
