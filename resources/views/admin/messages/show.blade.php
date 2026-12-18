@extends('layouts.admin')

@section('title', 'View Message')
@section('page_title', 'Message Details')

@section('content')
    <div class="max-w-3xl space-y-6">
        <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900">&larr; Back to Messages</a>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-5 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">{{ $message->subject }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">From <span class="font-semibold text-slate-800">{{ $message->name }}</span> ({{ $message->email }}) {{ $message->phone ? ' · ' . $message->phone : '' }}</p>
                </div>
                <span class="text-xs text-slate-400">{{ $message->created_at->format('M d, Y h:i A') }}</span>
            </div>

            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line bg-slate-50 rounded-xl p-4 border border-slate-200/70">
                {{ $message->message }}
            </div>

            <form action="{{ route('admin.messages.update', $message) }}" method="POST" class="space-y-4 pt-2 border-t border-slate-100">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Status</label>
                    <select name="status" class="w-48 px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="unread" @selected($message->status === 'unread')>Unread</option>
                        <option value="read" @selected($message->status === 'read')>Read</option>
                        <option value="replied" @selected($message->status === 'replied')>Replied</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Internal Admin Notes</label>
                    <textarea name="admin_notes" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('admin_notes', $message->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-500">Update Message</button>
            </form>
        </div>
    </div>
@endsection
