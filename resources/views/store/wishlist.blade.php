@extends('layouts.store')

@section('title', 'Saved Wishlist')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex items-end justify-between border-b border-stone-200 pb-6 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Curated Favorites</p>
                <h1 class="font-serif text-4xl font-semibold text-[#161513] mt-1">My Wishlist</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium text-stone-600 hover:text-[#161513] underline underline-offset-4">Browse More</a>
        </div>

        @if($wishlist->items->isEmpty())
            <div class="bg-white rounded-3xl border border-stone-200 p-16 text-center max-w-2xl mx-auto">
                <div class="w-16 h-16 rounded-full bg-[#F2EDE4] text-[#B85D3B] flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
                </div>
                <h2 class="font-serif text-3xl font-semibold text-[#161513]">Your wishlist is empty</h2>
                <p class="mt-2 text-sm text-stone-500">Tap the heart icon on any piece to save it here for later.</p>
                <a href="{{ route('shop.index') }}" class="mt-7 inline-flex px-8 py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Discover Pieces
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($wishlist->items as $wItem)
                    @if($wItem->product)
                        <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden flex flex-col">
                            <a href="{{ route('products.show', $wItem->product->slug) }}" class="aspect-[4/5] bg-[#F2EDE4] overflow-hidden block">
                                <img src="{{ $wItem->product->primary_image_url }}" alt="{{ $wItem->product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                            </a>
                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    @if($wItem->product->category)
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-stone-400">{{ $wItem->product->category->name }}</p>
                                    @endif
                                    <h3 class="font-medium text-base text-[#161513] mt-0.5">
                                        <a href="{{ route('products.show', $wItem->product->slug) }}" class="hover:text-[#B85D3B]">{{ $wItem->product->name }}</a>
                                    </h3>
                                    <p class="text-sm font-semibold text-[#161513] mt-1 tabular-nums">{{ $currencySymbol }}{{ number_format((float) $wItem->product->price, 2) }}</p>
                                </div>

                                <div class="flex flex-col gap-2 pt-2">
                                    @if($wItem->product->stock > 0)
                                        <form action="{{ route('wishlist.moveToCart', $wItem) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#161513] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#B85D3B] transition">
                                                Move to Bag
                                            </button>
                                        </form>
                                    @else
                                        <span class="w-full py-2.5 rounded-xl bg-stone-100 text-stone-500 text-center text-xs font-semibold uppercase">Out of Stock</span>
                                    @endif

                                    <form action="{{ route('wishlist.remove', $wItem) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full py-2 rounded-xl border border-stone-200 text-xs font-medium text-stone-500 hover:text-rose-600 hover:border-rose-200 transition">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
@endsection
