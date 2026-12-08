@extends('admin.layout')

@section('title', 'অর্ডার')

@section('content')
    <div><p class="section-eyebrow">বিক্রি</p><h1 class="mt-2 text-3xl font-bold">অর্ডার পরিচালনা</h1></div>
    <form class="mt-6 flex flex-wrap items-center gap-3" method="GET" action="{{ route('admin.orders.index') }}"><label class="text-sm font-semibold" for="status-filter">অর্ডারের অবস্থা</label><select id="status-filter" name="status" class="form-input max-w-xs"><option value="">সব অর্ডার</option>@foreach ($statuses as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="rounded-full bg-ink px-5 py-3 text-sm font-bold text-white">ফিল্টার</button></form>
    <div class="mt-6 overflow-x-auto rounded-3xl border border-ink/10 bg-white"><table class="admin-table min-w-[760px]"><thead><tr><th>অর্ডার</th><th>ক্রেতা</th><th>অর্ডারের অবস্থা</th><th>পেমেন্ট</th><th>সর্বমোট</th><th></th></tr></thead><tbody>
        @forelse ($orders as $order)
            <tr><td><strong class="block">{{ $order->order_number }}</strong><small class="text-muted">{{ $order->created_at->format('d M Y, h:i A') }}</small></td><td>{{ $order->customer_name }}<small class="mt-1 block text-muted">{{ $order->phone }}</small></td><td><span class="status-pill status-neutral">{{ ucfirst($order->status) }}</span></td><td><span class="status-pill {{ $order->payment?->status === 'paid' ? 'status-positive' : 'status-neutral' }}">{{ $order->payment?->status ?? 'pending' }}</span><small class="mt-1 block text-muted">{{ $order->payment?->method === 'bkash_manual' ? 'bKash' : 'COD' }}</small></td><td class="font-bold">৳ {{ number_format($order->total) }}</td><td><a class="rounded-full border border-ink/15 px-4 py-2 text-xs font-bold hover:bg-paper" href="{{ route('admin.orders.show', $order) }}">দেখুন</a></td></tr>
        @empty<tr><td colspan="6" class="py-12 text-center text-sm text-muted">কোনো অর্ডার পাওয়া যায়নি।</td></tr>@endforelse
    </tbody></table></div><div class="mt-5">{{ $orders->links() }}</div>
@endsection
