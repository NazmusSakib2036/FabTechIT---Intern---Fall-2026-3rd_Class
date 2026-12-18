@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
    <div class="space-y-6">
        <form action="{{ route('admin.messages.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search sender or subject..."
                   class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm w-64 focus:outline-none focus:border-indigo-500">
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:border-indigo-500">
                <option value="">All Statuses</option>
                <option value="unread" @selected($status === 'unread')>Unread</option>
                <option value="read" @selected($status === 'read')>Read</option>
                <option value="replied" @selected($status === 'replied')>Replied</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-medium">Filter</button>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-3.5">Sender</th>
                            <th class="px-6 py-3.5">Subject</th>
                            <th class="px-6 py-3.5">Status</th>
                            <th class="px-6 py-3.5">Received</th>
                            <th class="px-6 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($messages as $msg)
                            <tr class="hover:bg-slate-50/70 {{ $msg->status === 'unread' ? 'bg-indigo-50/30' : '' }}">
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-slate-900">{{ $msg->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $msg->email }}</p>
                                </td>
                                <td class="px-6 py-3.5 font-medium text-slate-800">{{ $msg->subject }}</td>
                                <td class="px-6 py-3.5">
                                    @php
                                        $cls = match($msg->status) {
                                            'replied' => 'bg-emerald-50 text-emerald-700',
                                            'read' => 'bg-slate-100 text-slate-700',
                                            default => 'bg-indigo-50 text-indigo-700',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $cls }}">{{ ucfirst($msg->status) }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-500">{{ $msg->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-3.5 text-right space-x-2">
                                    <a href="{{ route('admin.messages.show', $msg) }}" class="inline-flex px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">View</a>
                                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" class="inline"
                                          data-confirm="Delete this message from {{ $msg->name }}?" data-confirm-title="Delete Message">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex px-3 py-1.5 rounded-lg border border-rose-200 text-xs font-semibold text-rose-600 hover:bg-rose-50">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-slate-500">No messages found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-200">{{ $messages->links() }}</div>
        </div>
    </div>
@endsection
