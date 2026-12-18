@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)
@section('page_title', 'Order ' . $order->order_number)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">&larr; Back to Orders</a>
            <span class="text-xs text-slate-500">Placed {{ $order->created_at->format('M d, Y \a\t h:i A') }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Left: Items & History --}}
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Ordered Items</h2>
                    <div class="divide-y divide-slate-100">
                        @foreach($order->items as $item)
                            <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
                                <div class="flex items-center gap-3.5">
                                    <img src="{{ $item->image_url }}" alt="" class="w-12 h-14 rounded-lg object-cover bg-slate-100">
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                                        <p class="text-xs text-slate-500 font-mono">SKU: {{ $item->product_sku ?? 'N/A' }} &middot; {{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }} &times; {{ $item->quantity }}</p>
                                    </div>
                                </div>
                                <p class="font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) $item->total_price, 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-200 mt-4 pt-4 space-y-1.5 text-sm max-w-xs ml-auto">
                        <div class="flex justify-between text-slate-600"><span>Subtotal</span><span>{{ $currencySymbol }}{{ number_format((float) $order->subtotal, 2) }}</span></div>
                        @if($order->discount_amount > 0)
                            <div class="flex justify-between text-emerald-700"><span>Discount ({{ $order->coupon_code }})</span><span>-{{ $currencySymbol }}{{ number_format((float) $order->discount_amount, 2) }}</span></div>
                        @endif
                        <div class="flex justify-between text-slate-600"><span>Shipping</span><span>{{ $currencySymbol }}{{ number_format((float) $order->shipping_amount, 2) }}</span></div>
                        <div class="flex justify-between text-slate-600"><span>Tax</span><span>{{ $currencySymbol }}{{ number_format((float) $order->tax_amount, 2) }}</span></div>
                        <div class="flex justify-between text-base font-bold text-slate-900 border-t border-slate-200 pt-2"><span>Total</span><span>{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</span></div>
                    </div>
                </div>

                {{-- Order History Timeline --}}
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Order Status History</h2>
                    <div class="space-y-4">
                        @forelse($order->statusHistories as $hist)
                            <div class="flex items-start gap-3 text-sm">
                                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 mt-1.5 shrink-0"></span>
                                <div>
                                    <p class="font-semibold text-slate-900">
                                        {{ ucfirst($hist->status) }}
                                        <span class="text-xs font-normal text-slate-400 ml-2">{{ $hist->created_at->format('M d, Y h:i A') }}</span>
                                        @if($hist->actor)
                                            <span class="text-xs font-normal text-slate-500">by {{ $hist->actor->name }}</span>
                                        @endif
                                    </p>
                                    @if($hist->note)
                                        <p class="text-xs text-slate-600 mt-0.5">{{ $hist->note }}</p>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">No history logs recorded.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Right: Update Status & Customer Info --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <h2 class="text-base font-bold text-slate-900 mb-4">Update Order & Payment</h2>
                    <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Fulfillment Status</label>
                            <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-indigo-500">
                                @foreach(\App\Models\Order::STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Payment Status</label>
                            <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-indigo-500">
                                @foreach(\App\Models\Order::PAYMENT_STATUSES as $key => $label)
                                    <option value="{{ $key }}" @selected($order->payment_status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Activity Note (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Tracking number, dispatch update..."
                                      class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 transition">
                            Save Status Update
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3 text-sm">
                    <h2 class="text-base font-bold text-slate-900">Customer & Shipping</h2>
                    <div>
                        <p class="font-semibold text-slate-900">{{ $order->shipping_name }}</p>
                        <p class="text-xs text-slate-500">{{ $order->shipping_email }}</p>
                        <p class="text-xs text-slate-500">{{ $order->shipping_phone }}</p>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <p class="text-xs font-semibold uppercase text-slate-400">Address</p>
                        <p class="text-xs text-slate-700 mt-1 leading-relaxed">{{ $order->shipping_address_formatted }}</p>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <p class="text-xs font-semibold uppercase text-slate-400">Payment Method</p>
                        <p class="text-xs text-slate-700 mt-1 capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</p>
                    </div>
                    @if($order->user)
                        <div class="pt-2">
                            <a href="{{ route('admin.customers.show', $order->user) }}" class="text-xs font-semibold text-indigo-600 hover:underline">View Customer Profile &rarr;</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
