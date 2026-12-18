@extends('layouts.admin')

@section('title', 'Products')
@section('page_title', 'Product Catalog')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search name or SKU..."
                       class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <select name="category_id" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected($categoryId == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="active" @selected($status === 'active')>Active</option>
                    <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    <option value="low_stock" @selected($status === 'low_stock')>Low Stock (&le; 5)</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium hover:bg-slate-800">Filter</button>
                @if($search || $categoryId || $status)
                    <a href="{{ route('admin.products.index') }}" class="text-xs text-slate-500 hover:text-slate-900 px-2">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 transition shadow-sm">
                <span>+ Add Product</span>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Product</th>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Price</th>
                            <th class="px-6 py-3.5">Stock</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $product)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-11 h-12 rounded-lg object-cover bg-slate-100 shrink-0">
                                        <div>
                                            <p class="font-semibold text-slate-900">{{ $product->name }}</p>
                                            <p class="text-xs text-slate-500 font-mono">
                                                {{ $product->sku ?? 'NO-SKU' }}
                                                @if($product->is_featured)
                                                    <span class="ml-1.5 px-1.5 py-0.5 rounded bg-indigo-50 text-indigo-700 font-sans text-[10px] font-semibold">Featured</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $product->category?->name ?? 'Uncategorized' }}</td>
                                <td class="px-6 py-3.5 font-semibold tabular-nums">
                                    {{ $currencySymbol }}{{ number_format((float) $product->price, 2) }}
                                    @if($product->compare_price)
                                        <span class="block text-xs text-slate-400 line-through">{{ $currencySymbol }}{{ number_format((float) $product->compare_price, 2) }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->stock > 5 ? 'bg-emerald-50 text-emerald-700' : ($product->stock > 0 ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700') }}">
                                        {{ $product->stock }} in stock
                                    </span>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $product->is_active ? 'Active' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                          data-confirm="Delete '{{ $product->name }}' and all its images? This cannot be undone." data-confirm-title="Delete Product">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-12 text-center text-slate-500">No products found matching your criteria.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection
