@extends('layouts.store')

@section('title', 'Forgot Password')

@section('content')
    <div class="max-w-md mx-auto px-4 py-16">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-8 sm:p-10 shadow-sm">
            <div class="text-center mb-7">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Account Recovery</p>
                <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-1">Reset Your Password</h1>
                <p class="text-xs text-stone-500 mt-2">Enter your email address and we'll dispatch a secure password reset link.</p>
            </div>

            <form action="{{ route('password.email') }}" method="POST" data-submit-loading class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" data-loading-text="Sending Link..." class="w-full py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Send Reset Link
                </button>
            </form>

            <p class="text-center text-xs text-stone-500 mt-6">
                Remembered your password?
                <a href="{{ route('login') }}" class="font-semibold text-[#161513] underline underline-offset-4">Back to Sign In</a>
            </p>
        </div>
    </div>
@endsection
