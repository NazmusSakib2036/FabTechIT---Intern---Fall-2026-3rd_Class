@extends('layouts.admin')

@section('title', 'Admin Profile')
@section('page_title', 'Administrator Profile')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4">Profile Details</h2>
            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $admin->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                        @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                        @error('email')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Avatar</label>
                        <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold">
                    </div>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">Save Profile</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-base font-bold text-slate-900 mb-4">Change Password</h2>
            <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4 max-w-md">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Current Password</label>
                    <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @error('current_password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">New Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                    @error('password')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Confirm New Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-slate-800">Change Password</button>
            </form>
        </div>
    </div>
@endsection
