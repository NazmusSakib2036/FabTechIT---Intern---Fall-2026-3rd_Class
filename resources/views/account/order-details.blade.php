@extends('account.layout')

@section('title', 'Order ' . $order->order_number)

@section('account_content')
    @php
        $steps = ['pending', 'processing', 'shipped', 'delivered'];
        $currentIndex = array_search($order->status, $steps, true);
    @endphp

    <div class="space-y-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-stone-200">
                <div>
                    <a href="{{ route('account.orders') }}" class="text-xs font-semibold text-stone-500 hover:text-[#161513]">&larr; Back to My Orders</a>
                    <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-2">Order {{ $order->order_number }}</h1>
                    <p class="text-xs text-stone-500 mt-0.5">Placed on {{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">
                        {{ ucfirst($order->status) }}
                    </span>
                    @if($order->status === 'pending')
                        <form action="{{ route('account.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-4 py-1.5 rounded-full border border-rose-300 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition">
                                Cancel Order
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Visual Order Tracking Stepper --}}
            @if($order->status !== 'cancelled')
                <div class="py-8 border-b border-stone-200">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-6">Order Tracking</h2>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach($steps as $idx => $step)
                            @php $reached = $currentIndex !== false && $idx <= $currentIndex; @endphp
                            <div class="flex flex-col items-center text-center">
                                <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold {{ $reached ? 'bg-[#2F5D50] text-white' : 'bg-stone-100 text-stone-400' }}">
                                    {{ $idx + 1 }}
                                </div>
                                <span class="mt-2 text-xs font-semibold {{ $reached ? 'text-[#161513]' : 'text-stone-400' }}">
                                    {{ ucfirst($step) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Shipping & Payment Summary --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 py-6 border-b border-stone-200 text-sm">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Shipping Information</p>
                    <p class="font-semibold text-[#161513] mt-1.5">{{ $order->shipping_name }}</p>
                    <p class="text-stone-600 text-xs mt-1">{{ $order->shipping_address_formatted }}</p>
                    <p class="text-stone-500 text-xs mt-1">{{ $order->shipping_phone }} &middot; {{ $order->shipping_email }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Payment Summary</p>
                    <p class="font-semibold text-[#161513] mt-1.5 capitalize">Method: {{ str_replace('_', ' ', $order->payment_method) }}</p>
                    <p class="text-xs text-stone-600 mt-1">Status: <span class="font-semibold">{{ ucfirst($order->payment_status) }}</span></p>
                    @if($order->notes)
                        <p class="text-xs text-stone-500 mt-2">Note: "{{ $order->notes }}"</p>
                    @endif
                </div>
            </div>

            {{-- Items --}}
            <div class="py-6">
                <h2 class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-4">Items Ordered</h2>
                <div class="divide-y divide-stone-100">
                    @foreach($order->items as $item)
                        <div class="py-3.5 flex items-center justify-between gap-4 text-sm">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" class="w-14 h-16 rounded-xl object-cover bg-[#F2EDE4]">
                                <div>
                                    @if($item->product)
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium text-[#161513] hover:text-[#B85D3B]">{{ $item->product_name }}</a>
                                    @else
                                        <p class="font-medium text-[#161513]">{{ $item->product_name }}</p>
                                    @endif
                                    <p class="text-xs text-stone-500">{{ $currencySymbol }}{{ number_format((float) $item->unit_price, 2) }} &times; {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <p class="font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format((float) $item->total_price, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-stone-200 mt-4 pt-4 space-y-1.5 text-sm max-w-xs ml-auto">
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
                    <div class="flex justify-between text-base font-semibold text-[#161513] border-t border-stone-200 pt-2">
                        <span>Total</span>
                        <span class="tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Status Timeline History --}}
        @if($order->statusHistories->isNotEmpty())
            <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
                <h2 class="font-serif text-2xl font-semibold text-[#161513] mb-4">Status Activity</h2>
                <div class="space-y-4">
                    @foreach($order->statusHistories as $history)
                        <div class="flex items-start gap-3 text-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-[#B85D3B] mt-1.5 shrink-0"></span>
                            <div>
                                <p class="font-semibold text-[#161513]">{{ ucfirst($history->status) }} <span class="text-xs font-normal text-stone-400 ml-2">{{ $history->created_at->format('M d, Y h:i A') }}</span></p>
                                @if($history->note)
                                    <p class="text-xs text-stone-600 mt-0.5">{{ $history->note }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
