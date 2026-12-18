@extends('layouts.store')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <aside class="lg:col-span-3">
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sticky top-24">
                    <div class="flex items-center gap-3 pb-5 border-b border-stone-200">
                        @if(auth()->user()->avatar)
                            <img src="{{ Storage::disk('public')->url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 rounded-full bg-[#161513] text-white flex items-center justify-center font-serif text-xl font-semibold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-[#161513] truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-stone-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <nav class="mt-4 space-y-1 text-sm font-medium">
                        <a href="{{ route('account.dashboard') }}"
                           class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('account.dashboard') ? 'bg-[#161513] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            Overview
                        </a>
                        <a href="{{ route('account.orders') }}"
                           class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('account.orders*') ? 'bg-[#161513] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            My Orders
                        </a>
                        <a href="{{ route('account.profile') }}"
                           class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('account.profile') ? 'bg-[#161513] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            Profile & Addresses
                        </a>
                        <a href="{{ route('wishlist.index') }}"
                           class="block px-4 py-2.5 rounded-xl transition {{ request()->routeIs('wishlist.*') ? 'bg-[#161513] text-white' : 'text-stone-700 hover:bg-stone-100' }}">
                            Saved Wishlist
                        </a>
                    </nav>

                    <form method="POST" action="{{ route('logout') }}" class="mt-5 pt-4 border-t border-stone-200">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 rounded-xl text-sm font-medium text-rose-700 hover:bg-rose-50 transition">
                            Sign Out
                        </button>
                    </form>
                </div>
            </aside>

            <div class="lg:col-span-9">
                @yield('account_content')
            </div>
        </div>
    </div>
@endsection
