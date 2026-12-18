@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Executive Overview')

@section('content')
    <div class="space-y-8">
        {{-- Analytics KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Revenue</p>
                    <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold">{{ $currencySymbol }}</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ $currencySymbol }}{{ number_format($totalRevenue, 2) }}</p>
                <p class="text-xs text-slate-500 mt-1">Excluding cancelled orders</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Orders</p>
                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">{{ $pendingOrders }} pending</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($totalOrders) }}</p>
                <p class="text-xs text-slate-500 mt-1">All recorded store orders</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Products</p>
                    <span class="px-2.5 py-1 rounded-full {{ $lowStockProducts > 0 ? 'bg-rose-50 text-rose-700' : 'bg-emerald-50 text-emerald-700' }} text-xs font-semibold">
                        {{ $lowStockProducts }} low stock
                    </span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($totalProducts) }}</p>
                <p class="text-xs text-slate-500 mt-1">Active & draft catalog SKUs</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Customers</p>
                    <span class="px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-semibold">{{ $unreadMessages }} unread msgs</span>
                </div>
                <p class="text-3xl font-bold text-slate-900 mt-3 tabular-nums">{{ number_format($totalCustomers) }}</p>
                <p class="text-xs text-slate-500 mt-1">Registered customer accounts</p>
            </div>
        </div>

        {{-- Sales Overview Chart + Best Selling Products --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">Sales Overview (Last 14 Days)</h2>
                        <p class="text-xs text-slate-500">Daily gross revenue & order volume directly from MySQL</p>
                    </div>
                    <div class="flex items-center gap-4 text-xs">
                        <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2.5 h-2.5 rounded-xs bg-indigo-600"></span> Revenue ({{ $currencySymbol }})</span>
                    </div>
                </div>

                <div class="relative h-72 w-full">
                    <canvas id="sales-overview-chart" class="w-full h-full"></canvas>
                </div>
            </div>

            <div class="xl:col-span-4 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-base font-bold text-slate-900">Best Selling Products</h2>
                    <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Manage</a>
                </div>
                <div class="space-y-4">
                    @foreach($bestSellingProducts as $prod)
                        <div class="flex items-center gap-3">
                            <img src="{{ $prod->primary_image_url }}" alt="{{ $prod->name }}" class="w-11 h-12 rounded-lg object-cover bg-slate-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ $prod->name }}</p>
                                <p class="text-xs text-slate-500">{{ $prod->sales_count }} sold &middot; {{ $currencySymbol }}{{ number_format((float) $prod->price, 2) }}</p>
                            </div>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $prod->stock > 5 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $prod->stock }} left
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Recent Orders & Recent Customers --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
            <div class="xl:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Recent Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">View All Orders</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-6 py-3">Order</th>
                                <th class="px-6 py-3">Customer</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($recentOrders as $order)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-6 py-3.5 font-mono text-xs font-semibold">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:underline">{{ $order->order_number }}</a>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <p class="font-medium text-slate-900">{{ $order->shipping_name }}</p>
                                        <p class="text-xs text-slate-500">{{ $order->created_at->diffForHumans() }}</p>
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold ring-1 ring-inset {{ $order->status_badge_class }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3.5 text-right font-semibold tabular-nums">{{ $currencySymbol }}{{ number_format((float) $order->total, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="xl:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-base font-bold text-slate-900">Recent Customers</h2>
                    <a href="{{ route('admin.customers.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">All Customers</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($recentCustomers as $cust)
                        <div class="px-6 py-4 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-full bg-slate-900 text-white text-xs font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($cust->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.customers.show', $cust) }}" class="text-sm font-semibold text-slate-900 hover:text-indigo-600 truncate block">{{ $cust->name }}</a>
                                    <p class="text-xs text-slate-500 truncate">{{ $cust->email }}</p>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-sm font-semibold text-slate-900 tabular-nums">{{ $currencySymbol }}{{ number_format((float) ($cust->total_spent ?? 0), 2) }}</p>
                                <p class="text-xs text-slate-500">{{ $cust->orders_count }} {{ Str::plural('order', $cust->orders_count) }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="px-6 py-8 text-center text-sm text-slate-500">No customers registered yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('sales-overview-chart');
    if (!canvas) return;

    const labels = @json($chartLabels);
    const values = @json($chartRevenue);
    const orders = @json($chartOrders);
    const currency = @json($currencySymbol);

    function drawChart() {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.parentElement.getBoundingClientRect();
        canvas.width = rect.width * dpr;
        canvas.height = rect.height * dpr;
        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        const w = rect.width;
        const h = rect.height;
        const padLeft = 54;
        const padRight = 18;
        const padTop = 18;
        const padBottom = 34;
        const chartW = w - padLeft - padRight;
        const chartH = h - padTop - padBottom;

        ctx.clearRect(0, 0, w, h);

        const maxVal = Math.max(100, ...values) * 1.15;
        const gridSteps = 4;

        ctx.font = '11px "Plus Jakarta Sans", sans-serif';
        for (let i = 0; i <= gridSteps; i++) {
            const y = padTop + chartH - (chartH * (i / gridSteps));
            const val = Math.round((maxVal * i) / gridSteps);

            ctx.strokeStyle = '#E2E8F0';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padLeft, y);
            ctx.lineTo(w - padRight, y);
            ctx.stroke();

            ctx.fillStyle = '#64748B';
            ctx.textAlign = 'right';
            ctx.fillText(currency + val.toLocaleString(), padLeft - 8, y + 4);
        }

        const slotW = chartW / labels.length;
        const barW = Math.min(26, slotW * 0.54);

        values.forEach((v, idx) => {
            const barH = (v / maxVal) * chartH;
            const x = padLeft + idx * slotW + (slotW - barW) / 2;
            const y = padTop + chartH - barH;

            const grad = ctx.createLinearGradient(0, y, 0, padTop + chartH);
            grad.addColorStop(0, '#4F46E5');
            grad.addColorStop(1, '#818CF8');
            ctx.fillStyle = v > 0 ? grad : '#E2E8F0';

            const r = Math.min(6, barH / 2);
            const drawH = Math.max(barH, 3);
            const drawY = v > 0 ? y : padTop + chartH - 3;

            ctx.beginPath();
            ctx.roundRect(x, drawY, barW, drawH, [r, r, 0, 0]);
            ctx.fill();

            if (idx % 2 === 0 || labels.length <= 8) {
                ctx.fillStyle = '#64748B';
                ctx.textAlign = 'center';
                ctx.fillText(labels[idx], padLeft + idx * slotW + slotW / 2, h - 10);
            }
        });
    }

    drawChart();
    window.addEventListener('resize', drawChart);
});
</script>
@endpush
