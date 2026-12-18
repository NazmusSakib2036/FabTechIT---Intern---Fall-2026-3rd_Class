@extends('account.layout')

@section('title', 'My Account')

@section('account_content')
    <div class="space-y-6">
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#B85D3B]">Account Overview</p>
            <h1 class="font-serif text-3xl font-semibold text-[#161513] mt-1">Hello, {{ $user->name }}</h1>
            <p class="text-sm text-stone-500 mt-1">Manage your recent orders, shipping information, and personal preferences.</p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-[#FAF8F5] border border-stone-200/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Total Orders</p>
                    <p class="font-serif text-3xl font-semibold text-[#161513] mt-1 tabular-nums">{{ $totalOrders }}</p>
                </div>
                <div class="rounded-2xl bg-[#FAF8F5] border border-stone-200/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Total Spent</p>
                    <p class="font-serif text-3xl font-semibold text-[#161513] mt-1 tabular-nums">{{ $currencySymbol }}{{ number_format($totalSpent, 2) }}</p>
                </div>
                <div class="rounded-2xl bg-[#FAF8F5] border border-stone-200/70 p-4">
                    <p class="text-xs uppercase tracking-wider text-stone-500 font-semibold">Saved Wishlist</p>
                    <p class="font-serif text-3xl font-semibold text-[#161513] mt-1 tabular-nums">{{ $wishlistCount }}</p>
                </div>
            </div>
        </div>

        {{-- Default Address Card --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-400">Default Shipping Address</p>
                @if($defaultAddress)
                    <p class="text-sm font-semibold text-[#161513] mt-1">{{ $defaultAddress->full_name }} ({{ $defaultAddress->label }})</p>
                    <p class="text-sm text-stone-600">{{ $defaultAddress->formatted }}</p>
                @else
                    <p class="text-sm text-stone-500 mt-1">No shipping address saved yet.</p>
                @endif
            </div>
            <a href="{{ route('account.profile') }}" class="px-5 py-2.5 rounded-full border border-stone-300 text-xs font-semibold text-[#161513] hover:bg-stone-100 transition shrink-0">
                Manage Addresses
            </a>
        </div>

        {{-- Recent Orders --}}
        <div class="bg-white rounded-3xl border border-stone-200/80 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-serif text-2xl font-semibold text-[#161513]">Recent Orders</h2>
                <a href="{{ route('account.orders') }}" class="text-xs font-semibold text-[#B85D3B] hover:underline">View All</a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="py-10 text-center text-sm text-stone-500">
                    You haven't placed any orders yet. <a href="{{ route('shop.index') }}" class="text-[#161513] font-semibold underline">Start shopping</a>.
                </div>
            @else
                <div class="divide-y divide-stone-100">
                    @foreach($recentOrders as $order)
                        <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
                            <div>
                                <p class="font-mono font-semibold text-[#161513]">{{ $order->order_number }}</p>
                                <p class="text-xs text-stone-500">{{ $order->created_at->format('M d, Y') }} &middot; {{ $order->items->sum('quantity') }} items</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <span class="font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</span>
                                <a href="{{ route('account.orders.show', $order) }}" class="text-xs font-semibold text-[#161513] hover:text-[#B85D3B] underline">Details</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
