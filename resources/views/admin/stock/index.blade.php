@extends('admin.layout')

@section('title', 'স্টক ম্যানেজমেন্ট')

@section('content')
    <div><p class="section-eyebrow">ইনভেন্টরি</p><h1 class="mt-2 text-3xl font-bold">স্টক ম্যানেজমেন্ট</h1><p class="mt-2 text-sm text-muted">পরিমাণ বদলালে কারণসহ স্টক হিসাব সংরক্ষিত হয়। {{ $lowStockThreshold }} বা তার কম স্টক হলে সতর্কতা দেখাবে।</p></div>
    <section class="mt-6 overflow-hidden rounded-2xl border border-ink/10 bg-white">
        <div class="overflow-x-auto"><table class="admin-table"><thead><tr><th>পণ্য</th><th>বর্তমান স্টক</th><th>নতুন স্টক</th><th>পরিবর্তনের কারণ</th><th></th></tr></thead><tbody>
            @foreach ($products as $product)
                <tr><td><strong>{{ $product->name }}</strong><small class="block text-muted">SKU {{ $product->sku }}</small></td><td><span class="font-bold {{ $product->stock <= $lowStockThreshold ? 'text-red-600' : 'text-ink' }}">{{ number_format($product->stock) }} {{ $product->stock <= $lowStockThreshold ? '· কম স্টক' : 'টি' }}</span></td><td colspan="3"><form class="flex min-w-[500px] items-center gap-2" method="POST" action="{{ route('admin.stock.update', $product) }}">@csrf @method('PATCH')<input class="form-input w-28" type="number" min="0" max="1000000" name="stock" value="{{ $product->stock }}" required aria-label="নতুন স্টক"><input class="form-input min-w-48 flex-1" name="reason" maxlength="200" placeholder="যেমন: নতুন মাল এসেছে" required aria-label="পরিবর্তনের কারণ"><button class="rounded-xl bg-ink px-4 py-3 text-xs font-bold text-white hover:bg-orange" type="submit">আপডেট</button></form></td></tr>
            @endforeach
        </tbody></table></div>
        <div class="border-t border-ink/10 px-5 py-4">{{ $products->links() }}</div>
    </section>
    <section class="mt-8 overflow-hidden rounded-2xl border border-ink/10 bg-white">
        <div class="border-b border-ink/10 px-5 py-5"><h2 class="text-lg font-bold">সাম্প্রতিক স্টক হিসাব</h2></div>
        <div class="overflow-x-auto"><table class="admin-table"><thead><tr><th>তারিখ</th><th>পণ্য</th><th>পরিবর্তন</th><th>আগে → পরে</th><th>কারণ</th><th>অ্যাডমিন</th></tr></thead><tbody>
            @forelse ($movements as $movement)
                <tr><td>{{ $movement->created_at->format('d M Y, h:i A') }}</td><td>{{ $movement->product?->name ?? 'মুছে ফেলা পণ্য' }}</td><td class="font-bold {{ $movement->quantity_change > 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ $movement->quantity_change > 0 ? '+' : '' }}{{ $movement->quantity_change }}</td><td>{{ $movement->stock_before }} → {{ $movement->stock_after }}</td><td>{{ $movement->reason }}</td><td>{{ $movement->user?->name ?? '—' }}</td></tr>
            @empty
                <tr><td colspan="6" class="py-8 text-center text-muted">এখনো কোনো স্টক পরিবর্তনের হিসাব নেই।</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="border-t border-ink/10 px-5 py-4">{{ $movements->links() }}</div>
    </section>
@endsection
