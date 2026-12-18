@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page_title', 'Edit: ' . $product->name)

@section('content')
    <div class="max-w-4xl space-y-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 shadow-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Category</label>
                        <select name="category_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-indigo-500">
                            <option value="">Uncategorized</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">SKU</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm font-mono focus:outline-none focus:border-indigo-500">
                        @error('sku')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Price ({{ $currencySymbol }}) *</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Compare-at Price ({{ $currencySymbol }})</label>
                        <input type="number" step="0.01" min="0" name="compare_price" value="{{ old('compare_price', $product->compare_price) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Stock Quantity *</label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                        @error('slug')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Short Summary</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="500"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Full Description</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-indigo-500">{{ old('description', $product->description) }}</textarea>
                </div>

                @if($product->images->isNotEmpty())
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">Current Gallery (select primary image)</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach($product->images as $img)
                                <div class="border border-slate-200 rounded-xl p-2 bg-slate-50 space-y-2">
                                    <img src="{{ $img->url }}" alt="" class="w-full h-28 object-cover rounded-lg bg-white">
                                    <div class="flex items-center justify-between text-xs">
                                        <label class="flex items-center gap-1 cursor-pointer">
                                            <input type="radio" name="primary_image_id" value="{{ $img->id }}" @checked($img->is_primary) class="text-indigo-600">
                                            <span>Primary</span>
                                        </label>
                                        <button type="button" onclick="document.getElementById('del-img-{{ $img->id }}').submit()" class="text-rose-600 hover:underline font-medium">Remove</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Upload Additional Images</label>
                    <input type="file" name="images[]" multiple accept="image/*"
                           class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold hover:file:bg-indigo-100">
                </div>

                <div class="flex flex-wrap gap-6 pt-2">
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="rounded border-slate-300 text-indigo-600">
                        <span>Active (visible on storefront)</span>
                    </label>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-slate-300 text-indigo-600">
                        <span>Featured on Homepage</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500 transition">Save Changes</button>
                <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-100">Back to List</a>
            </div>
        </form>

        @foreach($product->images as $img)
            <form id="del-img-{{ $img->id }}" action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </div>
@endsection
