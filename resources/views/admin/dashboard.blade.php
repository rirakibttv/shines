@extends('admin.layout')

@section('title', 'ড্যাশবোর্ড')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="section-eyebrow">স্টোর ওভারভিউ</p><h1 class="mt-2 text-3xl font-bold">অ্যাডমিন ড্যাশবোর্ড</h1><p class="mt-2 text-sm text-muted">পণ্য, অর্ডার ও পেমেন্ট দেখুন।</p></div><a class="rounded-full bg-orange px-5 py-3 text-sm font-bold text-white hover:bg-orange-dark" href="{{ route('admin.products.create') }}">+ নতুন পণ্য</a></div>
    <div class="mt-7 grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-5">
        <article class="admin-stat"><span>মোট অর্ডার</span><strong>{{ number_format($orderCount) }}</strong><small>সব অর্ডার</small></article>
        <article class="admin-stat"><span>পেন্ডিং অর্ডার</span><strong>{{ number_format($pendingOrderCount) }}</strong><small>যাচাই বাকি</small></article>
        <article class="admin-stat"><span>সক্রিয় পণ্য</span><strong>{{ number_format($activeProductCount) }}</strong><small>মোট {{ number_format($productCount) }}টি পণ্য</small></article>
        <article class="admin-stat"><span>মোট অর্ডার মূল্য</span><strong>৳ {{ number_format($revenue) }}</strong><small>বাতিল অর্ডার বাদে</small></article>
        <a class="admin-stat transition hover:border-orange/40" href="{{ route('admin.stock.index') }}"><span>কম স্টক</span><strong>{{ number_format($lowStockCount) }}</strong><small>স্টক দেখুন →</small></a>
        <a class="admin-stat transition hover:border-orange/40" href="{{ route('admin.posts.index') }}"><span>প্রকাশিত পোস্ট</span><strong>{{ number_format($publishedPostCount) }}</strong><small>{{ number_format($draftPostCount) }}টি ড্রাফট · পোস্ট ম্যানেজ করুন →</small></a>
    </div>
    <section class="mt-8 overflow-hidden rounded-3xl border border-ink/10 bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink/10 px-5 py-5 sm:px-7"><div><h2 class="text-lg font-bold">সাম্প্রতিক অর্ডার</h2><p class="mt-1 text-xs text-muted">সর্বশেষ ৮টি</p></div><a class="text-sm font-bold text-orange" href="{{ route('admin.orders.index') }}">সব অর্ডার →</a></div>
        @if ($recentOrders->isEmpty())<p class="px-6 py-10 text-center text-sm text-muted">এখনো কোনো অর্ডার নেই।</p>@else<div class="divide-y divide-ink/10">@foreach ($recentOrders as $order)<a class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 transition hover:bg-paper sm:px-7" href="{{ route('admin.orders.show', $order) }}"><span><strong class="block text-sm">{{ $order->order_number }}</strong><small class="mt-1 block text-xs text-muted">{{ $order->customer_name }} · {{ $order->created_at->format('d M Y, h:i A') }}</small></span><span class="text-right"><strong class="block text-sm">৳ {{ number_format($order->total) }}</strong><small class="mt-1 block text-xs text-orange">{{ ucfirst($order->status) }} · {{ $order->payment?->status ?? 'pending' }}</small></span></a>@endforeach</div>@endif
    </section>
@endsection
