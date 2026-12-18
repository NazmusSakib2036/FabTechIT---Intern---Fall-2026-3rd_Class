@extends('layouts.admin')

@section('title', 'Customers')
@section('page_title', 'Customer Directory')

@section('content')
    <div class="space-y-6">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search name, email, or phone..."
                   class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm w-64 focus:outline-none focus:border-indigo-500">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <option value="">All Accounts</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="suspended" @selected($status === 'suspended')>Suspended</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium">Filter</button>
            @if($search || $status)
                <a href="{{ route('admin.customers.index') }}" class="text-xs text-slate-500 hover:text-slate-900 px-2">Reset</a>
            @endif
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Customer</th>
                            <th class="px-6 py-3.5">Phone</th>
                            <th class="px-6 py-3.5">Orders</th>
                            <th class="px-6 py-3.5">Total Spent</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $customer->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $customer->email }}</p>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600 text-xs">{{ $customer->phone ?? '—' }}</td>
                                <td class="px-6 py-3.5">{{ $customer->orders_count }}</td>
                                <td class="px-6 py-3.5 font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) ($customer->total_spent ?? 0), 2) }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $customer->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                        {{ $customer->is_active ? 'Active' : 'Suspended' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.customers.show', $customer) }}" class="inline-flex px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Details</a>
                                    <form action="{{ route('admin.customers.toggleStatus', $customer) }}" method="POST" class="inline"
                                          data-confirm="{{ $customer->is_active ? 'Suspend' : 'Reactivate' }} account for {{ $customer->name }}?"
                                          data-confirm-title="Update Customer Status">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg border {{ $customer->is_active ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-emerald-200 text-emerald-700 hover:bg-emerald-50' }} text-xs font-semibold">
                                            {{ $customer->is_active ? 'Suspend' : 'Activate' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">No customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">{{ $customers->links() }}</div>
        </div>
    </div>
@endsection
