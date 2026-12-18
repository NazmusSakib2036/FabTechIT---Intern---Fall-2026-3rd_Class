@extends('layouts.admin')

@section('title', 'Homepage Banners')
@section('page_title', 'Homepage Banners')

@section('content')
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="text-sm text-slate-500">Manage hero slides displayed on the storefront homepage.</p>
            <a href="{{ route('admin.banners.create') }}" class="px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">+ Add Banner</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($banners as $banner)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                    <div class="h-44 bg-slate-900 relative overflow-hidden">
                        @if($banner->image_url)
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                        @endif
                        <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $banner->is_active ? 'bg-emerald-500 text-white' : 'bg-slate-600 text-slate-100' }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            @if($banner->badge_text)
                                <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">{{ $banner->badge_text }}</p>
                            @endif
                            <h3 class="font-bold text-slate-900 mt-1">{{ $banner->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $banner->subtitle }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <span class="text-slate-400">Sort #{{ $banner->sort_order }}</span>
                            <div class="space-x-2">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="px-3 py-1.5 rounded-lg border border-slate-300 font-semibold text-slate-700 hover:bg-slate-100">Edit</a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline"
                                      data-confirm="Delete banner '{{ $banner->title }}'?" data-confirm-title="Delete Banner">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">No homepage banners created yet.</div>
            @endforelse
        </div>

        <div>{{ $banners->links() }}</div>
    </div>
@endsection
