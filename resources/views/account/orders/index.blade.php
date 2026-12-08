<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>আমার অর্ডার — Amigo Shines</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink">
        <header class="border-b border-ink/10 bg-white"><div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8"><a class="brand-lockup inline-flex items-center gap-2" href="{{ route('home') }}"><span class="grid h-10 w-10 place-items-center rounded-full bg-orange text-white">✦</span><span class="leading-none"><strong class="block text-xl">amigo</strong><small class="mt-1 block text-[.58rem] font-bold uppercase tracking-[.3em] text-muted">shines</small></span></a><form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm font-semibold text-muted hover:text-orange">লগআউট</button></form></div></header>
        <main class="mx-auto max-w-6xl px-5 py-10 sm:px-8 sm:py-14"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="section-eyebrow">আপনার অ্যাকাউন্ট</p><h1 class="mt-2 text-3xl font-bold">আমার অর্ডার</h1><p class="mt-2 text-sm text-muted">স্বাগতম, {{ auth()->user()->name }}</p></div><a class="rounded-full bg-ink px-5 py-3 text-sm font-bold text-white" href="{{ route('home') }}#products">নতুন অর্ডার</a></div>
            <div class="mt-7 overflow-hidden rounded-3xl border border-ink/10 bg-white">@if ($orders->isEmpty())<div class="px-6 py-14 text-center"><p class="font-bold">এখনো কোনো অর্ডার নেই।</p><a class="mt-4 inline-flex font-bold text-orange" href="{{ route('home') }}#products">পণ্য দেখুন →</a></div>@else<div class="divide-y divide-ink/10">@foreach ($orders as $order)<article class="flex flex-col gap-4 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7"><div><p class="text-xs font-semibold text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</p><h2 class="mt-1 font-bold">{{ $order->order_number }}</h2><p class="mt-1 text-sm text-muted">{{ $order->items_count }}টি পণ্য · {{ $order->status }}</p></div><div class="flex items-center justify-between gap-4 sm:justify-end"><strong>৳ {{ number_format($order->total) }}</strong><a class="rounded-full border border-ink/15 px-4 py-2 text-xs font-bold hover:bg-paper" href="{{ route('orders.show', $order->order_number) }}">বিস্তারিত</a></div></article>@endforeach</div>@endif</div><div class="mt-6">{{ $orders->links() }}</div>
        </main>
    </body>
</html>
