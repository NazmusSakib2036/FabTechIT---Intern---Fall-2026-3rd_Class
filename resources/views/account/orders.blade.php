@extends('account.layout')

@section('title', 'My Orders')

@section('account_content')
    <div class="bg-white rounded-3xl border border-stone-200/80 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-stone-200">
            <div>
                <h1 class="font-serif text-3xl font-semibold text-[#161513]">Order History</h1>
                <p class="text-xs text-stone-500 mt-1">Track shipments and inspect past purchases.</p>
            </div>
            <div class="flex flex-wrap gap-1.5 text-xs">
                <a href="{{ route('account.orders') }}" class="px-3 py-1.5 rounded-full {{ !$status ? 'bg-[#161513] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">All</a>
                @foreach(\App\Models\Order::STATUSES as $key => $label)
                    <a href="{{ route('account.orders', ['status' => $key]) }}" class="px-3 py-1.5 rounded-full {{ $status === $key ? 'bg-[#161513] text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        @if($orders->isEmpty())
            <div class="py-14 text-center">
                <p class="font-serif text-2xl font-semibold text-[#161513]">No orders found</p>
                <p class="text-sm text-stone-500 mt-1">Browse the storefront to place your first order.</p>
                <a href="{{ route('shop.index') }}" class="mt-5 inline-flex px-6 py-2.5 rounded-full bg-[#161513] text-white text-sm font-semibold">Shop Now</a>
            </div>
        @else
            <div class="divide-y divide-stone-100">
                @foreach($orders as $order)
                    <div class="py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-3">
                                <span class="font-mono text-sm font-bold text-[#161513]">{{ $order->order_number }}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $order->payment_badge_class }}">
                                    Payment: {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                            <p class="text-xs text-stone-500">
                                Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }} &middot; {{ $order->items->sum('quantity') }} {{ Str::plural('item', $order->items->sum('quantity')) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-5">
                            <span class="text-base font-semibold text-[#161513] tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</span>
                            <a href="{{ route('account.orders.show', $order) }}" class="px-5 py-2 rounded-full border border-stone-300 text-xs font-semibold text-[#161513] hover:bg-[#161513] hover:text-white transition">
                                View & Track
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
@endsection
