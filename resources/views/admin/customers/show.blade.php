@extends('layouts.admin')

@section('title', $customer->name)
@section('page_title', 'Customer: ' . $customer->name)

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">&larr; Back to Customers</a>
            <form action="{{ route('admin.customers.toggleStatus', $customer) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold {{ $customer->is_active ? 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' : 'bg-emerald-600 text-white hover:bg-emerald-500' }}">
                    {{ $customer->is_active ? 'Suspend Account' : 'Reactivate Account' }}
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">Account Info</p>
                <p class="text-lg font-bold text-slate-900 mt-1">{{ $customer->name }}</p>
                <p class="text-xs text-slate-500">{{ $customer->email }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $customer->phone ?? 'No phone' }}</p>
                <p class="text-xs text-slate-400 mt-2">Joined {{ $customer->created_at->format('M d, Y') }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">Lifetime Value</p>
                <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">{{ $currencySymbol }}{{ number_format($totalSpent, 2) }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ $customer->orders->count() }} total {{ Str::plural('order', $customer->orders->count()) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs uppercase text-slate-500 font-semibold">Saved Addresses ({{ $customer->addresses->count() }})</p>
                <div class="mt-2 space-y-2 text-xs text-slate-600">
                    @forelse($customer->addresses->take(2) as $addr)
                        <p><span class="font-semibold text-slate-900">{{ $addr->label }}:</span> {{ $addr->formatted }}</p>
                    @empty
                        <p class="text-slate-400">No saved addresses.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="text-base font-bold text-slate-900">Order History</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Order #</th>
                            <th class="px-6 py-3">Date</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Payment</th>
                            <th class="px-6 py-3 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customer->orders as $order)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-mono text-xs font-bold">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:underline">{{ $order->order_number }}</a>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-500">{{ $order->created_at->format('M d, Y') }}</td>
                                <td class="px-6 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">{{ ucfirst($order->status) }}</span></td>
                                <td class="px-6 py-3.5"><span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->payment_badge_class }}">{{ ucfirst($order->payment_status) }}</span></td>
                                <td class="px-6 py-3.5 text-right font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">This customer hasn't placed any orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
