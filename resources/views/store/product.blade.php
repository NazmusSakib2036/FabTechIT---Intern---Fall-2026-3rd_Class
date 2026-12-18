@extends('layouts.store')

@section('title', $product->name)

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Breadcrumb --}}
        <nav class="text-xs text-stone-500 flex flex-wrap items-center gap-2 mb-8">
            <a href="{{ route('home') }}" class="hover:text-[#161513]">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-[#161513]">Shop</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-[#161513]">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-[#161513] font-medium">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
            {{-- Gallery --}}
            <div class="lg:col-span-7 space-y-4">
                <div class="aspect-[4/5] rounded-3xl bg-[#F2EDE4] border border-stone-200/70 overflow-hidden relative">
                    <img id="product-main-image" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition duration-500">
                    @if($product->discount_percentage)
                        <span class="absolute top-5 left-5 px-3.5 py-1.5 rounded-full bg-[#B85D3B] text-white text-xs font-semibold">
                            Save {{ $product->discount_percentage }}%
                        </span>
                    @endif
                </div>

                @if($product->images->count() > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        @foreach($product->images as $idx => $img)
                            <button type="button" data-gallery-thumb="{{ $img->url }}"
                                    class="aspect-[4/5] rounded-2xl overflow-hidden bg-[#F2EDE4] border border-stone-200 transition {{ $idx === 0 ? 'ring-2 ring-[#161513]' : 'opacity-75 hover:opacity-100' }}">
                                <img src="{{ $img->url }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="lg:col-span-5 flex flex-col">
                @if($product->category)
                    <a href="{{ route('categories.show', $product->category->slug) }}"
                       class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B] hover:underline">
                        {{ $product->category->name }}
                    </a>
                @endif

                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-semibold text-[#161513] mt-2 leading-tight">
                    {{ $product->name }}
                </h1>

                <div class="mt-4 flex items-center gap-3">
                    <span class="text-2xl font-semibold text-[#161513] tabular-nums">
                        {{ $currencySymbol }}{{ number_format((float) $product->price, 2) }}
                    </span>
                    @if($product->compare_price && $product->compare_price > $product->price)
                        <span class="text-base text-stone-400 line-through tabular-nums">
                            {{ $currencySymbol }}{{ number_format((float) $product->compare_price, 2) }}
                        </span>
                    @endif
                </div>

                <div class="mt-4 flex items-center gap-3 text-xs">
                    @if($product->stock > 5)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span> In Stock ({{ $product->stock }} available)
                        </span>
                    @elseif($product->stock > 0)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 text-amber-800 font-semibold">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span> Low Stock — Only {{ $product->stock }} left
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 text-rose-800 font-semibold">
                            Out of Stock
                        </span>
                    @endif
                    @if($product->sku)
                        <span class="text-stone-400 font-mono">SKU: {{ $product->sku }}</span>
                    @endif
                </div>

                @if($product->short_description)
                    <p class="mt-6 text-stone-600 leading-relaxed text-[15px]">
                        {{ $product->short_description }}
                    </p>
                @endif

                {{-- Add to Cart & Wishlist --}}
                <div class="mt-8 space-y-3">
                    @if($product->stock > 0)
                        <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart class="flex items-stretch gap-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="flex items-center border border-stone-300 rounded-full bg-white px-2">
                                <button type="button" onclick="const i=this.nextElementSibling; if(i.value>1) i.value--;" class="w-9 h-11 text-lg text-stone-600 hover:text-[#161513]">&minus;</button>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                       class="w-10 text-center text-sm font-semibold focus:outline-none bg-transparent">
                                <button type="button" onclick="const i=this.previousElementSibling; if(Number(i.value)<{{ $product->stock }}) i.value++;" class="w-9 h-11 text-lg text-stone-600 hover:text-[#161513]">+</button>
                            </div>

                            <button type="submit" class="flex-1 py-3.5 px-6 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition-colors shadow-lg">
                                Add to Shopping Bag
                            </button>
                        </form>
                    @else
                        <button type="button" disabled class="w-full py-3.5 rounded-full bg-stone-200 text-stone-500 text-sm font-semibold cursor-not-allowed">
                            Currently Out of Stock
                        </button>
                    @endif

                    @auth
                        <form action="{{ route('wishlist.toggle') }}" method="POST" data-ajax-wishlist>
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="w-full py-3 px-6 rounded-full border border-stone-300 bg-white hover:border-[#161513] text-sm font-medium text-[#161513] flex items-center justify-center gap-2 transition">
                                <svg class="w-4 h-4 {{ $inWishlist ? 'fill-rose-500 text-rose-500' : 'text-stone-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                                </svg>
                                <span data-wishlist-label>{{ $inWishlist ? 'Saved to Wishlist' : 'Add to Wishlist' }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="w-full py-3 px-6 rounded-full border border-stone-300 bg-white hover:border-[#161513] text-sm font-medium text-[#161513] flex items-center justify-center gap-2 transition">
                            <svg class="w-4 h-4 text-stone-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                            </svg>
                            Sign in to Save to Wishlist
                        </a>
                    @endauth
                </div>

                {{-- Full Description & Studio Details --}}
                <div class="mt-10 border-t border-stone-200 pt-6 space-y-5">
                    @if($product->description)
                        <div>
                            <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-2">Details & Craftsmanship</h2>
                            <div class="text-sm text-stone-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
                        </div>
                    @endif

                    <div class="rounded-2xl bg-[#F2EDE4]/70 p-4 space-y-2 text-xs text-stone-700">
                        <p class="font-semibold text-[#161513]">Shipping & Returns</p>
                        <p>Complimentary express shipping on orders over {{ $currencySymbol }}{{ number_format((float) ($siteSettings['free_shipping_threshold'] ?? 150), 0) }}. Standard shipping {{ $currencySymbol }}{{ number_format((float) ($siteSettings['shipping_fee'] ?? 12), 2) }}.</p>
                        <p>30-day complimentary return & exchange policy.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->isNotEmpty())
            <section class="mt-20 pt-14 border-t border-stone-200">
                <h2 class="font-serif text-3xl font-semibold text-[#161513] mb-8">You May Also Appreciate</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $rel)
                        <x-product-card :product="$rel" :wishlistIds="$wishlistProductIds ?? []" :currencySymbol="$currencySymbol ?? '$'" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
