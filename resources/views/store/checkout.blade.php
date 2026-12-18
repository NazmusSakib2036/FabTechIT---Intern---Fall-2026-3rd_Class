@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Secure Checkout</p>
            <h1 class="font-serif text-4xl font-semibold text-[#161513] mt-1">Complete Your Order</h1>
        </div>

        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                <p class="font-semibold mb-1">Please fix the following errors:</p>
                <ul class="list-disc pl-5 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST" data-submit-loading class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            @csrf

            <div class="lg:col-span-7 space-y-8">
                {{-- Contact Email --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
                    <h2 class="font-serif text-2xl font-semibold text-[#161513] mb-4">1. Contact Information</h2>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Order Confirmation Email</label>
                        <input type="email" name="shipping_email" value="{{ old('shipping_email', $user->email) }}" required
                               class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                </div>

                {{-- Shipping Address --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 space-y-5">
                    <h2 class="font-serif text-2xl font-semibold text-[#161513]">2. Shipping Address</h2>

                    @if($addresses->isNotEmpty())
                        <div class="space-y-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Saved Addresses</p>
                            @foreach($addresses as $addr)
                                <label class="flex items-start gap-3 p-4 rounded-2xl border border-stone-200 hover:border-[#161513] cursor-pointer transition has-[:checked]:border-[#161513] has-[:checked]:bg-[#FAF8F5]">
                                    <input type="radio" name="saved_address_id" value="{{ $addr->id }}"
                                           @checked(old('saved_address_id', $defaultAddress?->id) == $addr->id)
                                           onchange="document.getElementById('new-address-fields').classList.add('hidden')"
                                           class="mt-1 text-[#161513] focus:ring-[#161513]">
                                    <div class="text-sm">
                                        <p class="font-semibold text-[#161513]">
                                            {{ $addr->label }} — {{ $addr->full_name }}
                                            @if($addr->is_default)
                                                <span class="ml-2 px-2 py-0.5 rounded-full bg-stone-200 text-[10px] uppercase">Default</span>
                                            @endif
                                        </p>
                                        <p class="text-stone-600 mt-0.5">{{ $addr->formatted }}</p>
                                        <p class="text-xs text-stone-500 mt-0.5">{{ $addr->phone }}</p>
                                    </div>
                                </label>
                            @endforeach

                            <label class="flex items-center gap-3 p-4 rounded-2xl border border-stone-200 hover:border-[#161513] cursor-pointer transition has-[:checked]:border-[#161513] has-[:checked]:bg-[#FAF8F5]">
                                <input type="radio" name="saved_address_id" value=""
                                       @checked(old('saved_address_id') === '' && $errors->any())
                                       onchange="document.getElementById('new-address-fields').classList.remove('hidden')"
                                       class="text-[#161513] focus:ring-[#161513]">
                                <span class="text-sm font-semibold text-[#161513]">Use a different shipping address</span>
                            </label>
                        </div>
                    @endif

                    <div id="new-address-fields" class="{{ ($addresses->isNotEmpty() && !(old('saved_address_id') === '' && $errors->any())) ? 'hidden' : '' }} grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Full Name</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Phone Number</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Street Address</label>
                            <input type="text" name="shipping_address_line_1" value="{{ old('shipping_address_line_1') }}" placeholder="Street address, P.O. box"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Apartment / Suite (Optional)</label>
                            <input type="text" name="shipping_address_line_2" value="{{ old('shipping_address_line_2') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">City</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">State / Province</label>
                            <input type="text" name="shipping_state" value="{{ old('shipping_state') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Postal Code</label>
                            <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Country</label>
                            <input type="text" name="shipping_country" value="{{ old('shipping_country', 'United States') }}"
                                   class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        </div>
                        <label class="sm:col-span-2 flex items-center gap-2 text-sm text-stone-700 pt-1">
                            <input type="checkbox" name="save_address" value="1" checked class="rounded border-stone-300 text-[#161513]">
                            <span>Save this address to my address book</span>
                        </label>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 space-y-4">
                    <h2 class="font-serif text-2xl font-semibold text-[#161513]">3. Payment Method</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <label class="p-4 rounded-2xl border border-stone-200 cursor-pointer has-[:checked]:border-[#161513] has-[:checked]:bg-[#FAF8F5] transition">
                            <input type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod') class="text-[#161513]">
                            <p class="font-semibold text-sm text-[#161513] mt-2">Cash on Delivery</p>
                            <p class="text-xs text-stone-500 mt-0.5">Pay upon courier arrival</p>
                        </label>
                        <label class="p-4 rounded-2xl border border-stone-200 cursor-pointer has-[:checked]:border-[#161513] has-[:checked]:bg-[#FAF8F5] transition">
                            <input type="radio" name="payment_method" value="card" @checked(old('payment_method') === 'card') class="text-[#161513]">
                            <p class="font-semibold text-sm text-[#161513] mt-2">Credit / Debit Card</p>
                            <p class="text-xs text-stone-500 mt-0.5">Instant authorization</p>
                        </label>
                        <label class="p-4 rounded-2xl border border-stone-200 cursor-pointer has-[:checked]:border-[#161513] has-[:checked]:bg-[#FAF8F5] transition">
                            <input type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer') class="text-[#161513]">
                            <p class="font-semibold text-sm text-[#161513] mt-2">Bank Transfer</p>
                            <p class="text-xs text-stone-500 mt-0.5">Direct wire settlement</p>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Delivery Notes (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="Gate code, concierge instructions, or gift note..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Order Review Sidebar --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 sticky top-24 space-y-6">
                    <h2 class="font-serif text-2xl font-semibold text-[#161513]">Order Review</h2>

                    <div class="divide-y divide-stone-100 max-h-80 overflow-y-auto pr-1">
                        @foreach($summary['items'] as $item)
                            <div class="py-3.5 flex items-center gap-4">
                                <div class="w-16 h-20 rounded-xl bg-[#F2EDE4] overflow-hidden shrink-0">
                                    <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-[#161513] truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-stone-500 mt-0.5">Qty: {{ $item->quantity }}</p>
                                </div>
                                <p class="text-sm font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format($item->line_total, 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="space-y-2.5 text-sm border-t border-stone-200 pt-5">
                        <div class="flex justify-between text-stone-600">
                            <span>Subtotal</span>
                            <span class="tabular-nums">{{ $currencySymbol }}{{ number_format($summary['subtotal'], 2) }}</span>
                        </div>
                        @if($summary['discount'] > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>Discount ({{ $summary['coupon']->code }})</span>
                                <span class="tabular-nums">-{{ $currencySymbol }}{{ number_format($summary['discount'], 2) }}</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-stone-600">
                            <span>Shipping</span>
                            <span class="tabular-nums">{{ $summary['shipping'] == 0 ? 'Complimentary' : $currencySymbol . number_format($summary['shipping'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Tax</span>
                            <span class="tabular-nums">{{ $currencySymbol }}{{ number_format($summary['tax'], 2) }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-semibold text-[#161513] border-t border-stone-200 pt-3">
                            <span>Total</span>
                            <span class="tabular-nums">{{ $currencySymbol }}{{ number_format($summary['total'], 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" data-loading-text="Placing Order..."
                            class="w-full py-4 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition shadow-lg">
                        Place Order — {{ $currencySymbol }}{{ number_format($summary['total'], 2) }}
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
