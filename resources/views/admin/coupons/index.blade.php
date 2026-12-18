@extends('layouts.admin')

@section('title', 'Coupons & Discounts')
@section('page_title', 'Coupons & Discounts')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Manage promotional discount codes applied at cart and checkout.</p>
            <a href="{{ route('admin.coupons.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">+ Create Coupon</a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Code</th>
                            <th class="px-6 py-3.5">Discount</th>
                            <th class="px-6 py-3.5">Min Order</th>
                            <th class="px-6 py-3.5">Usage</th>
                            <th class="px-6 py-3.5">Expires</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($coupons as $coupon)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5">
                                    <span class="font-mono font-bold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-md">{{ $coupon->code }}</span>
                                    @if($coupon->description)
                                        <p class="text-xs text-slate-500 mt-1">{{ $coupon->description }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 font-semibold">
                                    {{ $coupon->type === 'percentage' ? number_format((float) $coupon->value, 0) . '%' : $currencySymbol . number_format((float) $coupon->value, 2) }}
                                </td>
                                <td class="px-6 py-3.5">{{ $currencySymbol }}{{ number_format((float) $coupon->min_order_amount, 2) }}</td>
                                <td class="px-6 py-3.5 text-xs">{{ $coupon->used_count }} / {{ $coupon->max_uses ?? '∞' }}</td>
                                <td class="px-6 py-3.5 text-xs text-slate-500">{{ $coupon->expires_at ? $coupon->expires_at->format('M d, Y') : 'Never' }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.coupons.edit', $coupon) }}" class="inline-flex px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline"
                                          data-confirm="Delete coupon '{{ $coupon->code }}'?" data-confirm-title="Delete Coupon">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-6 py-10 text-center text-slate-500">No coupons configured.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">{{ $coupons->links() }}</div>
        </div>
    </div>
@endsection
