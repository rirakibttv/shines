<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'অ্যাডমিন') — {{ config('store.brand_name') }}</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <aside class="fixed inset-y-0 left-0 z-40 hidden w-72 flex-col bg-[#17251f] text-white lg:flex">
            <a class="flex items-center gap-3 border-b border-white/10 px-7 py-6" href="{{ route('admin.dashboard') }}">
                <span class="grid h-11 w-11 place-items-center rounded-full bg-orange text-xl">✦</span>
                <span class="leading-none"><strong class="block text-xl">amigo</strong><small class="mt-1 block text-[.6rem] font-bold uppercase tracking-[.3em] text-white/50">শপ ম্যানেজার</small></span>
            </a>
            <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6" aria-label="অ্যাডমিন মেনু">
                <p class="px-3 pb-2 text-[.65rem] font-bold uppercase tracking-[.18em] text-white/40">ওভারভিউ</p>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}"><span>⌂</span> ড্যাশবোর্ড</a>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.orders.*')]) href="{{ route('admin.orders.index') }}"><span>▣</span> অর্ডার</a>
                <p class="px-3 pb-2 pt-6 text-[.65rem] font-bold uppercase tracking-[.18em] text-white/40">ক্যাটালগ ও স্টক</p>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.products.*')]) href="{{ route('admin.products.index') }}"><span>▦</span> পণ্য</a>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.stock.*')]) href="{{ route('admin.stock.index') }}"><span>↗</span> স্টক ম্যানেজমেন্ট</a>
                <p class="px-3 pb-2 pt-6 text-[.65rem] font-bold uppercase tracking-[.18em] text-white/40">কনটেন্ট ও সাইট</p>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.posts.*')]) href="{{ route('admin.posts.index') }}"><span>▤</span> পোস্ট</a>
                <a @class(['admin-side-link', 'admin-side-link-active' => request()->routeIs('admin.settings.*')]) href="{{ route('admin.settings.edit') }}"><span>⚙</span> সাইট সেটিংস</a>
            </nav>
            <div class="space-y-2 border-t border-white/10 p-4">
                <a class="admin-side-link" href="{{ route('home') }}" target="_blank" rel="noreferrer"><span>↗</span> ওয়েবসাইট দেখুন</a>
                <div class="flex items-center justify-between gap-2 px-3 pt-3">
                    <span class="min-w-0"><strong class="block truncate text-xs">{{ auth()->user()->name }}</strong><small class="text-[.65rem] text-white/45">অ্যাডমিন অ্যাকাউন্ট</small></span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg px-2 py-2 text-xs font-semibold text-white/60 hover:bg-white/10 hover:text-white" type="submit">লগআউট</button></form>
                </div>
            </div>
        </aside>

        <div class="min-h-screen lg:pl-72">
            <header class="border-b border-ink/10 bg-white px-4 py-4 lg:hidden">
                <div class="flex items-center justify-between gap-3">
                    <a class="brand-lockup inline-flex items-center gap-2" href="{{ route('admin.dashboard') }}"><span class="grid h-9 w-9 place-items-center rounded-full bg-orange text-white">✦</span><span class="leading-none"><strong class="block text-lg">amigo</strong><small class="mt-1 block text-[.55rem] font-bold uppercase tracking-[.24em] text-muted">অ্যাডমিন</small></span></a>
                    <a class="text-xs font-bold text-orange" href="{{ route('home') }}">সাইট দেখুন ↗</a>
                </div>
            </header>
            <nav class="flex gap-2 overflow-x-auto border-b border-ink/10 bg-white px-4 py-3 lg:hidden" aria-label="অ্যাডমিন মেনু">
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">ড্যাশবোর্ড</a>
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.orders.*')]) href="{{ route('admin.orders.index') }}">অর্ডার</a>
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.products.*')]) href="{{ route('admin.products.index') }}">পণ্য</a>
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.stock.*')]) href="{{ route('admin.stock.index') }}">স্টক</a>
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.posts.*')]) href="{{ route('admin.posts.index') }}">পোস্ট</a>
                <a @class(['admin-mobile-link', 'admin-mobile-link-active' => request()->routeIs('admin.settings.*')]) href="{{ route('admin.settings.edit') }}">সেটিংস</a>
                <form class="shrink-0" method="POST" action="{{ route('logout') }}">@csrf<button class="admin-mobile-link text-muted" type="submit">লগআউট</button></form>
            </nav>
            <main class="mx-auto max-w-7xl px-4 py-7 sm:px-8 sm:py-10">
                @if (session('success'))<div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800" role="status">{{ session('success') }}</div>@endif
                @if (session('error'))<div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800" role="alert">{{ session('error') }}</div>@endif
                @if ($errors->any())<div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
                @yield('content')
            </main>
        </div>
    </body>
</html>
