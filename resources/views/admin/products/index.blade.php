@extends('admin.layout')

@section('title', 'পণ্য')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4"><div><p class="section-eyebrow">ক্যাটালগ</p><h1 class="mt-2 text-3xl font-bold">পণ্য পরিচালনা</h1></div><a class="rounded-full bg-orange px-5 py-3 text-sm font-bold text-white hover:bg-orange-dark" href="{{ route('admin.products.create') }}">+ নতুন পণ্য</a></div>
    <form class="mt-6 flex max-w-xl gap-2" method="GET" action="{{ route('admin.products.index') }}"><input class="form-input" type="search" name="search" value="{{ request('search') }}" placeholder="নাম বা SKU দিয়ে খুঁজুন"><button class="rounded-full bg-ink px-5 text-sm font-bold text-white">খুঁজুন</button></form>
    <div class="mt-6 overflow-x-auto rounded-3xl border border-ink/10 bg-white"><table class="admin-table min-w-[760px]"><thead><tr><th>পণ্য</th><th>ক্যাটাগরি</th><th>দাম</th><th>স্টক</th><th>অবস্থা</th><th>অ্যাকশন</th></tr></thead><tbody>
        @forelse ($products as $product)
            <tr><td><strong class="block">{{ $product->name }}</strong><small class="text-muted">{{ $product->sku }} · /{{ $product->slug }}</small></td><td>{{ $product->category_label }}</td><td>৳ {{ number_format($product->price) }}@if ($product->compare_at_price)<small class="ml-2 text-muted line-through">৳ {{ number_format($product->compare_at_price) }}</small>@endif</td><td>{{ number_format($product->stock) }}</td><td><span class="status-pill {{ $product->is_active ? 'status-positive' : 'status-neutral' }}">{{ $product->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span></td><td><div class="flex items-center gap-2"><a class="rounded-full border border-ink/15 px-4 py-2 text-xs font-bold hover:bg-paper" href="{{ route('admin.products.edit', $product) }}">সম্পাদনা</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}">@csrf @method('DELETE')<button class="rounded-full border border-red-200 px-4 py-2 text-xs font-bold text-red-700 hover:bg-red-50">মুছুন</button></form></div></td></tr>
        @empty<tr><td colspan="6" class="py-12 text-center text-sm text-muted">কোনো পণ্য পাওয়া যায়নি।</td></tr>@endforelse
    </tbody></table></div><div class="mt-5">{{ $products->links() }}</div>
@endsection
