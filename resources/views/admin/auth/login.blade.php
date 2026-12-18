<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — {{ $siteSettings['store_name'] ?? 'AURELIA' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-950 text-slate-100 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white font-bold text-xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-500/30">
                {{ substr($siteSettings['store_name'] ?? 'A', 0, 1) }}
            </div>
            <h1 class="text-2xl font-bold text-white">{{ $siteSettings['store_name'] ?? 'AURELIA' }} Admin Console</h1>
            <p class="text-xs text-slate-400 mt-1">Authorized personnel only. Sign in to manage store operations.</p>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 shadow-2xl">
            @if(session('error'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-rose-950/70 border border-rose-800 text-rose-200 text-xs">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="mb-5 px-4 py-3 rounded-xl bg-emerald-950/70 border border-emerald-800 text-emerald-200 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Admin Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@aurelia.test"
                           class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-indigo-500">
                    @error('email')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Password</label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-950 border border-slate-800 text-sm text-white focus:outline-none focus:border-indigo-500">
                    @error('password')<p class="text-xs text-rose-400 mt-1">{{ $message }}</p>@enderror
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-400">
                    <input type="checkbox" name="remember" class="rounded border-slate-700 bg-slate-950 text-indigo-600">
                    <span>Remember session</span>
                </label>

                <button type="submit" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition shadow-lg shadow-indigo-600/25">
                    Sign In to Admin Portal
                </button>
            </form>
        </div>

        <p class="text-center mt-6 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-slate-300 transition">&larr; Return to Storefront</a>
        </p>
    </div>
</body>
</html>
