<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="referrer" content="no-referrer">
        <title>অর্ডার {{ $order->order_number }} — Amigo Shines</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink" data-order-success>
        <main class="mx-auto max-w-3xl px-5 py-12 sm:px-8 sm:py-16">
            <section class="rounded-3xl border border-ink/10 bg-white p-6 shadow-sm sm:p-10">
                <div class="grid h-14 w-14 place-items-center rounded-full bg-emerald-50 text-2xl text-emerald-700" aria-hidden="true">✓</div>
                <p class="section-eyebrow mt-6">ধন্যবাদ, {{ $order->customer_name }}</p>
                <h1 class="mt-2 text-3xl font-bold">আপনার অর্ডার নেওয়া হয়েছে</h1>
                <p class="mt-2 text-sm text-muted">অর্ডার নম্বর <strong class="text-ink">{{ $order->order_number }}</strong></p>
                @if ($order->payment->method === 'bkash_manual' && $order->payment->status === 'pending')
                    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm leading-6 text-amber-900">bKash Transaction ID <strong>{{ $order->payment->transaction_id }}</strong> যাচাইয়ের অপেক্ষায় আছে। অ্যাডমিন যাচাই করে পেমেন্ট আপডেট করবেন।</div>
                @else
                    <div class="mt-6 rounded-2xl bg-paper p-4 text-sm leading-6">পেমেন্ট পদ্ধতি: <strong>{{ $order->payment->method === 'cash_on_delivery' ? 'ক্যাশ অন ডেলিভারি' : 'bKash' }}</strong></div>
                @endif
                <div class="mt-8 border-t border-ink/10 pt-5">
                    <h2 class="font-bold">অর্ডারের পণ্য</h2>
                    <div class="mt-3 divide-y divide-ink/10">
                        @foreach ($order->items as $item)
                            <div class="flex items-start justify-between gap-4 py-3 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><strong class="shrink-0">৳ {{ number_format($item->line_total) }}</strong></div>
                        @endforeach
                    </div>
                    <div class="mt-3 space-y-2 border-t border-ink/10 pt-4 text-sm">
                        <div class="flex justify-between text-muted"><span>পণ্যের দাম</span><span>৳ {{ number_format($order->subtotal) }}</span></div>
                        <div class="flex justify-between text-muted"><span>ডেলিভারি</span><span>৳ {{ number_format($order->delivery_fee) }}</span></div>
                        <div class="flex justify-between pt-2 text-base font-bold"><span>সর্বমোট</span><span>৳ {{ number_format($order->total) }}</span></div>
                    </div>
                </div>
                <div class="mt-8 rounded-2xl bg-paper p-4 text-sm leading-6"><strong>ডেলিভারি ঠিকানা</strong><br>{{ $order->address }}, {{ $order->district }}<br>ফোন: {{ $order->phone }}</div>
                <div class="mt-8 flex flex-wrap gap-3"><a class="rounded-full bg-orange px-6 py-3 text-sm font-bold text-white hover:bg-orange-dark" href="{{ route('home') }}">কেনাকাটা চালিয়ে যান</a>@auth<a class="rounded-full border border-ink/15 px-6 py-3 text-sm font-bold" href="{{ route('account.orders.index') }}">আমার অর্ডার</a>@endauth</div>
            </section>
        </main>
    </body>
</html>
