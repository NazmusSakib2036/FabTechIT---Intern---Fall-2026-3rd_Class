@extends('layouts.store')

@section('title', $searchTerm !== '' ? "Search: {$searchTerm}" : 'Search Products')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-10 mb-10">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Catalog Search</p>
            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-[#161513] mt-1">
                @if($searchTerm !== '')
                    Results for "{{ $searchTerm }}"
                @else
                    Search the Collection
                @endif
            </h1>

            <form action="{{ route('search') }}" method="GET" class="mt-6 grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-5">
                    <input type="text" name="q" value="{{ $searchTerm }}" placeholder="Search by product name, material, SKU..."
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                </div>
                <div class="md:col-span-3">
                    <select name="category" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm bg-white focus:outline-none focus:border-[#161513]">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" @selected($activeCategory?->id === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <select name="sort" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm bg-white focus:outline-none focus:border-[#161513]">
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="bestselling" @selected($sort === 'bestselling')>Best Selling</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price: Low-High</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price: High-Low</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <button type="submit" class="w-full py-3 rounded-xl bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                        Search
                    </button>
                </div>
            </form>

            <p class="mt-4 text-xs text-stone-500">Found <span class="font-semibold text-[#161513]">{{ $products->total() }}</span> matching {{ Str::plural('product', $products->total()) }}.</p>
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-3xl border border-stone-200 p-14 text-center">
                <h2 class="font-serif text-2xl font-semibold text-[#161513]">No products matched your search</h2>
                <p class="mt-2 text-sm text-stone-500">Try a broader keyword or explore one of our popular categories below.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                    @foreach($categories as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="px-4 py-2 rounded-full border border-stone-300 text-xs font-medium text-stone-700 hover:border-[#161513] hover:text-[#161513] transition">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product" :wishlistIds="$wishlistProductIds ?? []" :currencySymbol="$currencySymbol ?? '$'" />
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
