@extends('layouts.store')

@section('title', 'Order Confirmed')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-12 shadow-sm">
            <div class="text-center">
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4.5 12.75 6 6 9-13.5"/></svg>
                </div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Order Confirmed</p>
                <h1 class="font-serif text-4xl font-semibold text-[#161513] mt-1">Thank you, {{ $order->shipping_name }}</h1>
                <p class="mt-2 text-sm text-stone-600">
                    Your order <span class="font-mono font-semibold text-[#161513]">{{ $order->order_number }}</span> has been received and is now being prepared.
                </p>
            </div>

            <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#FAF8F5] rounded-2xl p-5 text-sm">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Shipping To</p>
                    <p class="font-medium text-[#161513] mt-1">{{ $order->shipping_name }}</p>
                    <p class="text-stone-600 text-xs mt-0.5">{{ $order->shipping_address_formatted }}</p>
                    <p class="text-stone-500 text-xs mt-0.5">{{ $order->shipping_phone }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Payment & Status</p>
                    <p class="font-medium text-[#161513] mt-1 capitalize">{{ str_replace('_', ' ', $order->payment_method) }} ({{ ucfirst($order->payment_status) }})</p>
                    <p class="text-xs text-stone-600 mt-0.5">Order Status: <span class="font-semibold">{{ ucfirst($order->status) }}</span></p>
                </div>
            </div>

            <div class="mt-8 border-t border-stone-200 pt-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-4">Items Ordered</h2>
                <div class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-12 h-14 rounded-lg object-cover bg-[#F2EDE4]">
                                <div>
                                    <p class="font-medium text-[#161513]">{{ $item->product_name }}</p>
                                    <p class="text-xs text-stone-500">Qty: {{ $item->quantity }} &times; {{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }}</p>
                                </div>
                            </div>
                            <p class="font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) $item->total_price, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 mt-4 pt-4 space-y-1.5 text-sm">
                    <div class="flex justify-between text-stone-600">
                        <span>Subtotal</span>
                        <span class="tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->subtotal, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-emerald-700">
                            <span>Discount</span>
                            <span class="tabular-nums">-{{ $currencySymbol }}{{ number_format((float) $order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between text-stone-600">
                        <span>Shipping</span>
                        <span class="tabular-nums">{{ $order->shipping_amount == 0 ? 'Complimentary' : $currencySymbol . number_format((float) $order->shipping_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-stone-600">
                        <span>Tax</span>
                        <span class="tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->tax_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-semibold text-[#161513] pt-2 border-t border-stone-100">
                        <span>Total Paid / Due</span>
                        <span class="tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3">
                <a href="{{ route('account.orders.show', $order) }}" class="w-full sm:w-auto px-7 py-3 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition text-center">
                    Track Order Status
                </a>
                <a href="{{ route('shop.index') }}" class="w-full sm:w-auto px-7 py-3 rounded-full border border-stone-300 text-sm font-semibold text-[#161513] hover:bg-stone-100 transition text-center">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endsection
