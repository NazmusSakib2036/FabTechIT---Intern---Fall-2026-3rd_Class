@extends('layouts.admin')

@section('title', 'Categories')
@section('page_title', 'Category Management')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form action="{{ route('admin.categories.index') }}" method="GET" class="flex items-center gap-2.5">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search categories..."
                       class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium">Search</button>
            </form>

            <a href="{{ route('admin.categories.create') }}" class="inline-flex px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 transition">
                + Add Category
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Category</th>
                            <th class="px-6 py-3.5">Slug</th>
                            <th class="px-6 py-3.5">Products</th>
                            <th class="px-6 py-3.5">Order</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($categories as $category)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $category->image_url ?? asset('images/placeholder-product.svg') }}" alt="" class="w-10 h-10 rounded-lg object-cover bg-slate-100 shrink-0">
                                        <span class="font-semibold text-slate-900">{{ $category->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                                <td class="px-6 py-3.5">{{ $category->products_count }}</td>
                                <td class="px-6 py-3.5">{{ $category->sort_order }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $category->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $category->is_active ? 'Active' : 'Hidden' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="inline-flex px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                          data-confirm="Delete category '{{ $category->name }}'? Products inside will become uncategorized." data-confirm-title="Delete Category">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-10 text-center text-slate-500">No categories found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">{{ $categories->links() }}</div>
        </div>
    </div>
@endsection
