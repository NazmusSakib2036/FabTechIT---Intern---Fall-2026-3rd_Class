@extends('layouts.store')

@section('title', 'Product Categories')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="max-w-2xl mb-10">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Curated Departments</p>
            <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#161513] mt-2">Explore by Category</h1>
            <p class="mt-3 text-stone-600">Browse our full studio catalog organized across apparel, leather goods, lighting, acoustics, horology, and botanical care.</p>
        </div>

        @if($categories->isEmpty())
            <div class="bg-white rounded-3xl border border-stone-200 p-14 text-center">
                <p class="font-serif text-2xl font-semibold">No categories available yet.</p>
                <a href="{{ route('shop.index') }}" class="mt-4 inline-flex px-6 py-2.5 rounded-full bg-[#161513] text-white text-sm font-semibold">Go to Shop</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="group bg-white rounded-3xl border border-stone-200/80 overflow-hidden hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div class="aspect-[4/3] bg-[#F2EDE4] overflow-hidden relative">
                            <img src="{{ $category->image_url ?? asset('images/placeholder-product.svg') }}" alt="{{ $category->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-white/90 backdrop-blur-xs text-xs font-semibold text-[#161513]">
                                {{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}
                            </span>
                        </div>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h2 class="font-serif text-2xl font-semibold text-[#161513] group-hover:text-[#B85D3B] transition">{{ $category->name }}</h2>
                                @if($category->description)
                                    <p class="mt-2 text-sm text-stone-600 leading-relaxed">{{ $category->description }}</p>
                                @endif
                            </div>
                            <span class="mt-5 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.14em] text-[#161513] group-hover:text-[#B85D3B]">
                                Explore Collection
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
