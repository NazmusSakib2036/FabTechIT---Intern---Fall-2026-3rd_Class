@extends('layouts.store')

@section('title', 'Contact Us')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5 space-y-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Client Concierge</p>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-[#161513] mt-2">Get in Touch</h1>
                    <p class="mt-3 text-stone-600 leading-relaxed">Have a question about sizing, materials, bespoke gifting, or an existing order? Send us a message and our team will reply promptly.</p>
                </div>

                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 space-y-4 text-sm">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Flagship Studio</p>
                        <p class="font-medium text-[#161513] mt-1">{{ $siteSettings['store_address'] ?? '412 Mercer Street, New York, NY 10013' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Email</p>
                        <p class="font-medium text-[#161513] mt-1">{{ $siteSettings['contact_email'] ?? 'concierge@aurelia-store.com' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Telephone</p>
                        <p class="font-medium text-[#161513] mt-1">{{ $siteSettings['contact_phone'] ?? '+1 (212) 555-0194' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Hours</p>
                        <p class="text-stone-600 mt-1">Monday – Saturday, 9:00 AM – 6:00 PM EST</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-10 shadow-sm">
                    <h2 class="font-serif text-2xl font-semibold text-[#161513] mb-6">Send a Message</h2>

                    <form action="{{ route('contact.store') }}" method="POST" data-submit-loading class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Your Name</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required
                                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                                @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required
                                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                                @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Phone (Optional)</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}"
                                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" required placeholder="Order inquiry, sizing, press..."
                                       class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                                @error('subject')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Message</label>
                            <textarea name="message" rows="5" required placeholder="How can we assist you?"
                                      class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">{{ old('message') }}</textarea>
                            @error('message')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <button type="submit" data-loading-text="Sending..." class="px-8 py-3.5 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
