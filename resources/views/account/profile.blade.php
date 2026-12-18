@extends('account.layout')

@section('title', 'My Profile & Addresses')

@section('account_content')
    <div class="space-y-8">
        {{-- Profile Details --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
            <h1 class="font-serif text-3xl font-semibold text-[#161513] mb-6">Personal Information</h1>

            <form action="{{ route('account.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                        @error('phone')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1.5">Profile Photo (Optional)</label>
                        <input type="file" name="avatar" accept="image/*"
                               class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-[#F2EDE4] file:text-[#161513] file:font-semibold hover:file:bg-stone-200">
                        @error('avatar')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <button type="submit" class="px-7 py-3 rounded-full bg-[#161513] text-white text-sm font-semibold hover:bg-[#B85D3B] transition">
                    Save Profile Changes
                </button>
            </form>
        </div>

        {{-- Shipping Address Book --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-serif text-2xl font-semibold text-[#161513]">Shipping Addresses</h2>
                    <p class="text-xs text-stone-500 mt-0.5">Manage saved delivery locations for faster checkout.</p>
                </div>
            </div>

            @if($addresses->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($addresses as $addr)
                        <div class="rounded-2xl border {{ $addr->is_default ? 'border-[#161513] bg-[#FAF8F5]' : 'border-stone-200' }} p-4 flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider text-[#B85D3B]">{{ $addr->label }}</span>
                                    @if($addr->is_default)
                                        <span class="px-2 py-0.5 rounded-full bg-[#161513] text-white text-[10px] font-semibold">Default</span>
                                    @endif
                                </div>
                                <p class="font-semibold text-sm text-[#161513] mt-1.5">{{ $addr->full_name }}</p>
                                <p class="text-xs text-stone-600 mt-0.5">{{ $addr->formatted }}</p>
                                <p class="text-xs text-stone-500 mt-0.5">{{ $addr->phone }}</p>
                            </div>
                            <div class="flex items-center gap-3 pt-2 border-t border-stone-200/70 text-xs">
                                @if(!$addr->is_default)
                                    <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-semibold text-[#161513] hover:text-[#B85D3B]">Set Default</button>
                                    </form>
                                @endif
                                <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Add New Address Form --}}
            <form action="{{ route('account.addresses.store') }}" method="POST" class="border-t border-stone-200 pt-6 space-y-4">
                @csrf
                <h3 class="text-sm font-semibold text-[#161513]">Add New Shipping Address</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Label</label>
                        <input type="text" name="label" value="{{ old('label', 'Home') }}" required placeholder="Home, Office..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Recipient Full Name</label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->name) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Street Address</label>
                        <input type="text" name="address_line_1" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Apt / Suite (Optional)</label>
                        <input type="text" name="address_line_2"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">City</label>
                        <input type="text" name="city" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">State / Province</label>
                        <input type="text" name="state"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Postal Code</label>
                        <input type="text" name="postal_code" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Country</label>
                        <input type="text" name="country" value="United States" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-xs text-stone-700">
                    <input type="checkbox" name="is_default" value="1" class="rounded border-stone-300 text-[#161513]">
                    <span>Set as default shipping address</span>
                </label>
                <button type="submit" class="px-6 py-2.5 rounded-full bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#B85D3B] transition">
                    Save Address
                </button>
            </form>
        </div>

        {{-- Change Password --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
            <h2 class="font-serif text-2xl font-semibold text-[#161513] mb-5">Security & Password</h2>
            <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4 max-w-lg">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Current Password</label>
                    <input type="password" name="current_password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('current_password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">New Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#161513]">
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-full border border-stone-300 text-sm font-semibold text-[#161513] hover:bg-stone-100 transition">
                    Update Password
                </button>
            </form>
        </div>
    </div>
@endsection
