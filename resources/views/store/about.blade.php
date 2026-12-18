@extends('layouts.store')

@section('title', 'About Us')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#B85D3B]">Our Story</p>
                <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#161513] mt-2 leading-tight">
                    Quiet luxury crafted for everyday permanence.
                </h1>
                <p class="mt-5 text-stone-600 leading-relaxed text-base">
                    {{ $siteSettings['about_story'] ?? 'Founded in New York, Aurelia curates enduring essentials crafted from responsible materials—bridging architectural minimalism with tactile everyday warmth.' }}
                </p>
                <p class="mt-4 text-stone-600 leading-relaxed text-base">
                    We collaborate directly with family-owned textile mills in Biella, saddlery workshops in Tuscany, and precision acoustics engineers to bring heirloom-grade objects directly to your doorstep without traditional retail markups.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('shop.index') }}" class="px-7 py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                        Explore the Catalog
                    </a>
                    <a href="{{ route('contact') }}" class="px-7 py-3.5 rounded-full border border-stone-300 text-sm font-semibold text-[#161513] hover:bg-stone-100 transition">
                        Visit or Contact Us
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-2 gap-4">
                <div class="bg-[#161513] text-white rounded-3xl p-8">
                    <p class="font-serif text-5xl font-semibold">{{ $stats['products'] }}+</p>
                    <p class="text-xs uppercase tracking-widest text-stone-400 mt-2">Curated Studio Pieces</p>
                </div>
                <div class="bg-white border border-stone-200 rounded-3xl p-8">
                    <p class="font-serif text-5xl font-semibold text-[#161513]">{{ $stats['categories'] }}</p>
                    <p class="text-xs uppercase tracking-widest text-stone-500 mt-2">Craft Departments</p>
                </div>
                <div class="bg-[#F2EDE4] rounded-3xl p-8 col-span-2">
                    <p class="font-serif text-2xl font-semibold text-[#161513]">"Buy fewer things, expect more from each one."</p>
                    <p class="text-xs text-stone-600 mt-2 uppercase tracking-widest">— Aurelia Design Philosophy</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-3xl border border-stone-200/80 p-8">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-[#B85D3B]">01 / Provenance</span>
                <h2 class="font-serif text-2xl font-semibold text-[#161513] mt-2">Traceable Materials</h2>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">From 19.5-micron merino wool to vegetable-tanned bridle leather, every material is selected for longevity and natural patina.</p>
            </div>
            <div class="bg-white rounded-3xl border border-stone-200/80 p-8">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-[#B85D3B]">02 / Proportion</span>
                <h2 class="font-serif text-2xl font-semibold text-[#161513] mt-2">Timeless Silhouettes</h2>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">We reject disposable micro-trends in favor of balanced proportions that remain relevant across seasons and spaces.</p>
            </div>
            <div class="bg-white rounded-3xl border border-stone-200/80 p-8">
                <span class="text-xs font-semibold uppercase tracking-[0.16em] text-[#B85D3B]">03 / Care</span>
                <h2 class="font-serif text-2xl font-semibold text-[#161513] mt-2">Concierge Support</h2>
                <p class="mt-2 text-sm text-stone-600 leading-relaxed">Every order is backed by a 2-year craftsmanship guarantee and responsive human support from our studio team.</p>
            </div>
        </div>
    </div>
@endsection
