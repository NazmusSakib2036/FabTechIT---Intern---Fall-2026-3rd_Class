@extends('layouts.store')

@section('title', 'Set New Password')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Account Security</p>
                <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-1">Choose New Password</h1>
            </div>

            <form action="{{ route('password.update') }}" method="POST" data-submit-loading class="space-y-4">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">New Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                </div>

                <button type="submit" data-loading-text="Updating..." class="w-full py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Reset Password
                </button>
            </form>
        </div>
    </div>
@endsection
