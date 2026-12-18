@extends('layouts.store')

@section('title', 'Shopping Bag')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-end justify-between border-b border-stone-200 pb-6 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Your Selection</p>
                <h1 class="font-serif text-4xl font-semibold text-[#161513] mt-1">Shopping Bag</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium text-stone-600 hover:text-[#161513] underline underline-offset-4">Continue Shopping</a>
        </div>

        @if($summary['items']->isEmpty())
            <div class="bg-white rounded-3xl border border-stone-200 p-16 text-center max-w-2xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-[#F2EDE4] text-[#B85D3B] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                </div>
                <h2 class="font-serif text-3xl font-semibold text-[#161513]">Your bag is currently empty</h2>
                <p class="mt-2 text-sm text-stone-500">Explore our seasonal collection of tailored apparel, leather goods, and studio objects.</p>
                <a href="{{ route('shop.index') }}" class="mt-7 inline-flex px-8 py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Explore Collection
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Items List --}}
                <div class="lg:col-span-8 space-y-4">
                    {{-- Free Shipping Progress --}}
                    @php
                        $threshold = max(1, $summary['free_shipping_threshold']);
                        $pct = min(100, (int) round((($summary['subtotal'] - $summary['discount']) / $threshold) * 100));
                    @endphp
                    <div class="bg-white rounded-2xl border border-stone-200/80 p-5">
                        @if($summary['remaining_for_free_shipping'] > 0)
                            <p class="text-sm text-stone-700">
                                Add <span class="font-semibold text-[#161513]">{{ $currencySymbol }}{{ number_format($summary['remaining_for_free_shipping'], 2) }}</span> more to unlock <span class="font-semibold text-[#2F5D50]">Complimentary Express Shipping</span>.
                            </p>
                        @else
                            <p class="text-sm font-medium text-[#2F5D50]">You've unlocked Complimentary Express Shipping!</p>
                        @endif
                        <div class="mt-3 h-2 rounded-full bg-stone-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#2F5D50] transition-all duration-500" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>

                    @foreach($summary['items'] as $item)
                        <div class="bg-white rounded-2xl border border-stone-200/80 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-5">
                            <a href="{{ route('products.show', $item->product->slug) }}" class="w-24 h-28 rounded-xl bg-[#F2EDE4] overflow-hidden shrink-0">
                                <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            </a>

                            <div class="flex-1 min-w-0">
                                @if($item->product->category)
                                    <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">{{ $item->product->category->name }}</p>
                                @endif
                                <h3 class="font-medium text-base text-[#161513] mt-0.5">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-[#B85D3B] transition">{{ $item->product->name }}</a>
                                </h3>
                                <p class="text-sm text-stone-500 mt-1 tabular-nums">{{ $currencySymbol }}{{ number_format((float) $item->product->price, 2) }} each</p>

                                <div class="mt-3 flex flex-wrap items-center gap-4">
                                    <form action="{{ route('cart.update', $item) }}" method="POST" class="inline-flex items-center border border-stone-300 rounded-full bg-[#FAF8F5]">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" name="quantity" value="{{ max(0, $item->quantity - 1) }}" class="w-8 h-8 text-stone-600 hover:text-[#161513]">&minus;</button>
                                        <span class="px-3 text-xs font-semibold tabular-nums">{{ $item->quantity }}</span>
                                        <button type="submit" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}" class="w-8 h-8 text-stone-600 hover:text-[#161513]">+</button>
                                    </form>

                                    <form action="{{ route('cart.remove', $item) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-medium text-stone-400 hover:text-rose-600 transition">Remove</button>
                                    </form>
                                </div>
                            </div>

                            <div class="sm:text-right">
                                <p class="text-base font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format($item->line_total, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sticky top-24 space-y-6">
                        <h2 class="font-serif text-2xl font-semibold text-[#161513]">Order Summary</h2>

                        {{-- Coupon Form --}}
                        @if($summary['coupon'])
                            <div class="flex items-center justify-between px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-sm">
                                <div>
                                    <p class="font-semibold text-emerald-900">Code: {{ $summary['coupon']->code }}</p>
                                    <p class="text-xs text-emerald-700">{{ $summary['coupon']->description }}</p>
                                </div>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-700 hover:underline">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="code" placeholder="Promo code (e.g. WELCOME10)"
                                       class="flex-1 px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm uppercase focus:outline-none focus:border-[#161513]">
                                <button type="submit" class="px-4 py-2.5 rounded-xl bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#B85D3B] transition">Apply</button>
                            </form>
                        @endif

                        <div class="space-y-3 text-sm border-t border-stone-200 pt-5">
                            <div class="flex justify-between text-stone-600">
                                <span>Subtotal ({{ $summary['item_count'] }} {{ Str::plural('item', $summary['item_count']) }})</span>
                                <span class="font-medium text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format($summary['subtotal'], 2) }}</span>
                            </div>
                            @if($summary['discount'] > 0)
                                <div class="flex justify-between text-emerald-700">
                                    <span>Discount</span>
                                    <span class="font-medium tabular-nums">-{{ $currencySymbol }}{{ number_format($summary['discount'], 2) }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-stone-600">
                                <span>Estimated Shipping</span>
                                <span class="font-medium text-[#161513] tabular-nums">
                                    {{ $summary['shipping'] == 0 ? 'Complimentary' : $currencySymbol . number_format($summary['shipping'], 2) }}
                                </span>
                            </div>
                            <div class="flex justify-between text-stone-600">
                                <span>Estimated Tax ({{ $siteSettings['tax_rate'] ?? 5 }}%)</span>
                                <span class="font-medium text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format($summary['tax'], 2) }}</span>
                            </div>
                            <div class="flex justify-between text-base font-semibold text-[#161513] border-t border-stone-200 pt-3">
                                <span>Total</span>
                                <span class="tabular-nums">{{ $currencySymbol }}{{ number_format($summary['total'], 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition shadow-lg">
                            Proceed to Checkout
                        </a>
                        @guest
                            <p class="text-xs text-center text-stone-500">You'll be asked to sign in or create an account to complete your order.</p>
                        @endguest
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
