@extends('layouts.store')

@section('title', 'Create Account')

@section('content')
    <div class="max-w-md mx-auto px-4 py-14">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-8">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Join Us</p>
                <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-1">Create Customer Account</h1>
                <p class="text-xs text-stone-500 mt-1.5">Track orders, save favorites, and speed through checkout.</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST" data-submit-loading class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Phone (Optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('phone')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Password (min 8 chars)</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                </div>

                <button type="submit" data-loading-text="Creating Account..." class="w-full py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Create Account
                </button>
            </form>

            <p class="text-center text-xs text-stone-500 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-[#161513] hover:text-[#B85D3B] underline underline-offset-4">Sign in</a>
            </p>
        </div>
    </div>
@endsection
