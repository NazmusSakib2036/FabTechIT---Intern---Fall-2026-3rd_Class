@props(['product', 'wishlistIds' => [], 'currencySymbol' => '$'])

@php
    $isWishlisted = in_array($product->id, $wishlistIds ?? [], true);
    $primaryUrl = $product->primary_image_url;
    $secondaryUrl = $product->secondary_image_url;
    $discount = $product->discount_percentage;
@endphp

<div class="group flex flex-col bg-white rounded-2xl border border-stone-200/80 overflow-hidden hover:shadow-[0_18px_40px_-15px_rgba(22,21,19,0.12)] hover:-translate-y-1 transition-all duration-300">
    <div class="relative aspect-[4/5] bg-[#F2EDE4] overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $primaryUrl }}" alt="{{ $product->name }}" loading="lazy"
                 class="w-full h-full object-cover product-card-img product-card-img-primary {{ $secondaryUrl ? 'group-hover:opacity-0' : '' }}">
            @if($secondaryUrl)
                <img src="{{ $secondaryUrl }}" alt="{{ $product->name }}" loading="lazy"
                     class="w-full h-full object-cover product-card-img absolute inset-0 opacity-0 group-hover:opacity-100 group-hover:scale-105">
            @endif
        </a>

        {{-- Top Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none">
            @if($discount)
                <span class="px-2.5 py-1 rounded-full bg-[#B85D3B] text-white text-[11px] font-semibold tracking-wide">-{{ $discount }}%</span>
            @endif
            @if($product->is_featured && !$discount)
                <span class="px-2.5 py-1 rounded-full bg-[#161513]/90 text-white text-[11px] font-medium tracking-wide">Featured</span>
            @endif
            @if($product->stock < 1)
                <span class="px-2.5 py-1 rounded-full bg-stone-800/90 text-stone-100 text-[11px] font-medium">Sold Out</span>
            @elseif($product->stock <= 5)
                <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-900 text-[11px] font-semibold">Low Stock</span>
            @endif
        </div>

        {{-- Wishlist Button --}}
        @auth
            <form action="{{ route('wishlist.toggle') }}" method="POST" data-ajax-wishlist class="absolute top-3 right-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" aria-label="Toggle wishlist"
                        class="w-9 h-9 rounded-full bg-white/90 backdrop-blur-xs shadow-sm flex items-center justify-center hover:bg-white transition">
                    <svg class="w-4 h-4 {{ $isWishlisted ? 'fill-rose-500 text-rose-500' : 'text-stone-600' }} transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                    </svg>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" aria-label="Sign in to save to wishlist"
               class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur-xs shadow-sm flex items-center justify-center hover:bg-white transition">
                <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                </svg>
            </a>
        @endauth

        {{-- Quick Add to Bag --}}
        <div class="absolute inset-x-3 bottom-3 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart>
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#161513]/95 backdrop-blur-xs text-white text-xs font-semibold tracking-wider uppercase hover:bg-[#B85D3B] transition-colors flex items-center justify-center gap-2 shadow-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Quick Add
                    </button>
                </form>
            @else
                <span class="block text-center w-full py-2.5 px-4 rounded-xl bg-stone-200/95 text-stone-600 text-xs font-semibold tracking-wider uppercase">Out of Stock</span>
            @endif
        </div>
    </div>

    <div class="p-4 flex-1 flex flex-col justify-between gap-2">
        <div>
            @if($product->category)
                <a href="{{ route('categories.show', $product->category->slug) }}" class="text-[11px] font-semibold uppercase tracking-[0.14em] text-stone-500 hover:text-[#B85D3B] transition">
                    {{ $product->category->name }}
                </a>
            @endif
            <h3 class="mt-1 font-medium text-[15px] text-[#161513] leading-snug line-clamp-2">
                <a href="{{ route('products.show', $product->slug) }}" class="hover:text-[#B85D3B] transition">{{ $product->name }}</a>
            </h3>
        </div>

        <div class="flex items-baseline gap-2 pt-1">
            <span class="text-base font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format((float) $product->price, 2) }}</span>
            @if($product->compare_price && $product->compare_price > $product->price)
                <span class="text-xs text-stone-400 line-through tabular-nums">{{ $currencySymbol }}{{ number_format((float) $product->compare_price, 2) }}</span>
            @endif
        </div>
    </div>
</div>
