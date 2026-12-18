@extends('layouts.store')

@section('title', 'Sign In')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-8">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Welcome Back</p>
                <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-1">Sign In to Your Account</h1>
                <p class="text-xs text-stone-500 mt-1.5">Access your orders, wishlist, and saved addresses.</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST" data-submit-loading class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-xs font-semibold uppercase tracking-wider text-stone-500">Password</label>
                        <a href="{{ route('password.request') }}" class="text-xs text-[#B85D3B] hover:underline">Forgot password?</a>
                    </div>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-stone-600">
                    <input type="checkbox" name="remember" class="rounded border-stone-300 text-[#161513]">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit" data-loading-text="Signing In..." class="w-full py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Sign In
                </button>
            </form>

            <p class="text-center text-xs text-stone-500 mt-6">
                New to {{ $siteSettings['store_name'] ?? 'AURELIA' }}?
                <a href="{{ route('register') }}" class="font-semibold text-[#161513] hover:text-[#B85D3B] underline underline-offset-4">Create an account</a>
            </p>
        </div>
    </div>
@endsection
