@extends('layouts.store')

@section('title', $activeCategory ? $activeCategory->name : 'Shop All Products')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{-- Header --}}
        <div class="pb-8 border-b border-stone-200 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <nav class="text-xs text-stone-500 flex items-center gap-2 mb-2">
                    <a href="{{ route('home') }}" class="hover:text-[#161513]">Home</a>
                    <span>/</span>
                    @if($activeCategory)
                        <a href="{{ route('shop.index') }}" class="hover:text-[#161513]">Shop</a>
                        <span>/</span>
                        <span class="text-[#161513] font-medium">{{ $activeCategory->name }}</span>
                    @else
                        <span class="text-[#161513] font-medium">Shop</span>
                    @endif
                </nav>
                <h1 class="font-serif text-4xl font-semibold text-[#161513]">
                    {{ $activeCategory ? $activeCategory->name : 'All Products' }}
                </h1>
                @if($activeCategory?->description)
                    <p class="mt-2 text-stone-600 max-w-2xl">{{ $activeCategory->description }}</p>
                @endif
            </div>
            <p class="text-sm text-stone-500">Showing <span class="font-semibold text-[#161513]">{{ $products->total() }}</span> {{ Str::plural('item', $products->total()) }}</p>
        </div>

        <div class="pt-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Sidebar Filters --}}
            <aside class="lg:col-span-3">
                <form action="{{ $activeCategory ? route('categories.show', $activeCategory->slug) : route('shop.index') }}" method="GET"
                      class="bg-white rounded-2xl border border-stone-200/80 p-5 space-y-6 sticky top-24">
                    @if($searchTerm !== '')
                        <input type="hidden" name="q" value="{{ $searchTerm }}">
                    @endif

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-3">Categories</h3>
                        <ul class="space-y-1.5 text-sm">
                            <li>
                                <a href="{{ route('shop.index') }}"
                                   class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ !$activeCategory ? 'bg-[#161513] text-white font-medium' : 'text-stone-700 hover:bg-stone-100' }}">
                                    <span>All Collections</span>
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                <li>
                                    <a href="{{ route('categories.show', $cat->slug) }}"
                                       class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ $activeCategory?->id === $cat->id ? 'bg-[#161513] text-white font-medium' : 'text-stone-700 hover:bg-stone-100' }}">
                                        <span>{{ $cat->name }}</span>
                                        <span class="text-xs {{ $activeCategory?->id === $cat->id ? 'text-stone-300' : 'text-stone-400' }}">{{ $cat->products_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="border-t border-stone-200 pt-5">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-3">Price Range ({{ $currencySymbol }})</h3>
                        <div class="grid grid-cols-2 gap-2.5">
                            <div>
                                <label class="text-[11px] text-stone-500">Min</label>
                                <input type="number" step="1" min="0" name="min_price" value="{{ $minPrice }}" placeholder="0"
                                       class="mt-1 w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                            </div>
                            <div>
                                <label class="text-[11px] text-stone-500">Max</label>
                                <input type="number" step="1" min="0" name="max_price" value="{{ $maxPrice }}" placeholder="1000"
                                       class="mt-1 w-full px-3 py-2 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-stone-200 pt-5">
                        <h3 class="text-xs font-semibold uppercase tracking-[0.16em] text-stone-500 mb-3">Sort By</h3>
                        <select name="sort" class="w-full px-3 py-2.5 rounded-xl border border-stone-300 text-sm bg-white focus:outline-none focus:border-[#161513]">
                            <option value="newest" @selected($sort === 'newest')>Newest Arrivals</option>
                            <option value="bestselling" @selected($sort === 'bestselling')>Best Selling</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-stone-700 cursor-pointer">
                        <input type="checkbox" name="in_stock" value="1" @checked($inStock) class="rounded border-stone-300 text-[#161513] focus:ring-[#161513]">
                        <span>In stock only</span>
                    </label>

                    <div class="flex flex-col gap-2 pt-2">
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                            Apply Filters
                        </button>
                        <a href="{{ $activeCategory ? route('categories.show', $activeCategory->slug) : route('shop.index') }}"
                           class="w-full py-2 text-center rounded-xl text-xs font-medium text-stone-500 hover:text-[#161513]">
                            Reset Filters
                        </a>
                    </div>
                </form>
            </aside>

            {{-- Product Grid --}}
            <div class="lg:col-span-9">
                @if($products->isEmpty())
                    <div class="bg-white rounded-3xl border border-stone-200 p-14 text-center">
                        <div class="w-16 h-16 rounded-full bg-[#F2EDE4] text-[#B85D3B] flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.6 10.6Z"/></svg>
                        </div>
                        <h3 class="font-serif text-2xl font-semibold text-[#161513]">No matching pieces found</h3>
                        <p class="mt-2 text-sm text-stone-500 max-w-md mx-auto">Try adjusting your price filter or exploring all available collections.</p>
                        <a href="{{ route('shop.index') }}" class="mt-6 inline-flex px-6 py-2.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                            Browse All Products
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach($products as $product)
                            <x-product-card :product="$product" :wishlistIds="$wishlistProductIds ?? []" :currencySymbol="$currencySymbol ?? '$'" />
                        @endforeach
                    </div>

                    <div class="mt-10">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
