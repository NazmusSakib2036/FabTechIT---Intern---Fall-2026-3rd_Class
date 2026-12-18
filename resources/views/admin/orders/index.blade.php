@extends('layouts.admin')

@section('title', 'Orders')
@section('page_title', 'Order Management')

@section('content')
    <div class="space-y-6">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $search }}" placeholder="Order #, customer name or email..."
                   class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm w-64 focus:outline-none focus:border-indigo-500">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <option value="">All Order Statuses</option>
                @foreach(\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="payment_status" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <option value="">All Payment Statuses</option>
                @foreach(\App\Models\Order::PAYMENT_STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected($paymentStatus === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium">Filter</button>
            @if($search || $status || $paymentStatus)
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-slate-500 hover:text-slate-900 px-2">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Order #</th>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Date</th>
                            <th class="px-6 py-3.5">Order Status</th>
                            <th class="px-6 py-3.5">Payment</th>
                            <th class="px-6 py-3.5 text-right">Total</th>
                            <th class="px-6 py-3.5 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($orders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-mono text-xs font-bold text-slate-900">{{ $order->order_number }}</td>
                                <td class="px-6 py-3.5">
                                    <p class="font-medium text-slate-900">{{ $order->shipping_name }}</p>
                                    <p class="text-xs text-slate-500">{{ $order->shipping_email }}</p>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->payment_badge_class }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="inline-flex px-3.5 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-semibold hover:bg-indigo-100">Manage</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-12 text-center text-slate-500">No orders found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">{{ $orders->links() }}</div>
        </div>
    </div>
@endsection
