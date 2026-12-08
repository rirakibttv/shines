<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>চেকআউট — Amigo Shines</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink antialiased">
        <header class="border-b border-ink/10 bg-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">
                <a class="brand-lockup inline-flex items-center gap-2" href="{{ route('home') }}"><span class="grid h-10 w-10 place-items-center rounded-full bg-orange text-white">✦</span><span class="leading-none"><strong class="block text-xl">amigo</strong><small class="mt-1 block text-[.58rem] font-bold uppercase tracking-[.3em] text-muted">shines</small></span></a>
                <a class="text-sm font-semibold text-muted hover:text-orange" href="{{ route('home') }}#products">← কেনাকাটায় ফিরুন</a>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-5 py-10 sm:px-8 sm:py-14">
            <div class="mb-8"><p class="section-eyebrow">অর্ডার সম্পন্ন করুন</p><h1 class="mt-2 text-3xl font-bold sm:text-4xl">চেকআউট</h1><p class="mt-2 text-sm text-muted">ডেলিভারি ঠিকানা ও পেমেন্ট পদ্ধতি দিন।</p></div>
            <form class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_380px]" method="POST" action="{{ route('checkout.store') }}" data-checkout-form data-delivery-fee="{{ $deliveryFee }}">
                @csrf
                <input type="hidden" name="items" value="[]" data-checkout-items>
                <div class="space-y-6">
                    @if ($errors->any())
                        <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>
                    @endif
                    <section class="rounded-3xl border border-ink/10 bg-white p-5 sm:p-7">
                        <h2 class="text-lg font-bold">ডেলিভারি তথ্য</h2>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <label class="form-field sm:col-span-2">আপনার নাম <span class="text-orange">*</span><input name="customer_name" value="{{ old('customer_name', auth()->user()?->name) }}" autocomplete="name" required maxlength="255" class="form-input" placeholder="পূর্ণ নাম"></label>
                            <label class="form-field">মোবাইল নম্বর <span class="text-orange">*</span><input name="phone" value="{{ old('phone', auth()->user()?->phone) }}" autocomplete="tel" inputmode="tel" pattern="01[3-9][0-9]{8}" required class="form-input" placeholder="01XXXXXXXXX">@error('phone')<small class="field-error">{{ $message }}</small>@enderror</label>
                            <label class="form-field">ইমেইল <span class="text-muted">(ঐচ্ছিক)</span><input name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" class="form-input" placeholder="name@example.com"></label>
                            <label class="form-field sm:col-span-2">জেলা <span class="text-orange">*</span><input name="district" value="{{ old('district') }}" autocomplete="address-level1" required maxlength="100" class="form-input" placeholder="আপনার জেলা"></label>
                            <label class="form-field sm:col-span-2">সম্পূর্ণ ঠিকানা <span class="text-orange">*</span><textarea name="address" autocomplete="street-address" required maxlength="3000" rows="3" class="form-input resize-y" placeholder="বাসা/রোড, এলাকা ও পোস্টকোড">{{ old('address') }}</textarea></label>
                            <label class="form-field sm:col-span-2">ডেলিভারি নোট <span class="text-muted">(ঐচ্ছিক)</span><textarea name="delivery_note" rows="2" maxlength="1000" class="form-input resize-y" placeholder="ডেলিভারির জন্য অতিরিক্ত নির্দেশনা">{{ old('delivery_note') }}</textarea></label>
                        </div>
                    </section>

                    <section class="rounded-3xl border border-ink/10 bg-white p-5 sm:p-7">
                        <h2 class="text-lg font-bold">পেমেন্ট পদ্ধতি</h2>
                        <div class="mt-5 grid gap-3 sm:grid-cols-2">
                            <label class="payment-option"><input type="radio" name="payment_method" value="cash_on_delivery" @checked(old('payment_method', 'cash_on_delivery') === 'cash_on_delivery')><span><strong class="block text-sm">ক্যাশ অন ডেলিভারি</strong><small class="mt-1 block text-xs text-muted">পণ্য হাতে পেয়ে পেমেন্ট করুন</small></span></label>
                            <label class="payment-option"><input type="radio" name="payment_method" value="bkash_manual" @checked(old('payment_method') === 'bkash_manual')><span><strong class="block text-sm">bKash ম্যানুয়াল পেমেন্ট</strong><small class="mt-1 block text-xs text-muted">আগে Send Money করে তথ্য দিন</small></span></label>
                        </div>
                        <div class="mt-4 hidden rounded-2xl bg-orange/5 p-4" data-bkash-fields>
                            <p class="text-sm leading-6">bKash Send Money করুন এই নম্বরে: <strong class="select-all text-orange">{{ $bkashNumber }}</strong>। অর্ডার যাচাই না হওয়া পর্যন্ত পেমেন্ট পেন্ডিং থাকবে।</p>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <label class="form-field">যে নম্বর থেকে পাঠিয়েছেন<input name="sender_phone" value="{{ old('sender_phone') }}" inputmode="tel" pattern="01[3-9][0-9]{8}" class="form-input" placeholder="01XXXXXXXXX">@error('sender_phone')<small class="field-error">{{ $message }}</small>@enderror</label>
                                <label class="form-field">bKash Transaction ID<input name="transaction_id" value="{{ old('transaction_id') }}" class="form-input uppercase" placeholder="যেমন: 8N7ABC123">@error('transaction_id')<small class="field-error">{{ $message }}</small>@enderror</label>
                            </div>
                        </div>
                    </section>
                </div>

                <aside class="rounded-3xl border border-ink/10 bg-white p-5 sm:p-7 lg:sticky lg:top-6">
                    <h2 class="text-lg font-bold">আপনার অর্ডার</h2>
                    <div class="mt-3" data-checkout-summary></div>
                    <p class="mt-3 text-sm leading-6 text-red-700" data-checkout-cart-error role="status" aria-live="polite"></p>
                    <div class="mt-3 space-y-3 border-t border-ink/10 pt-4 text-sm">
                        <div class="flex items-center justify-between"><span class="text-muted">পণ্যের দাম</span><strong data-checkout-subtotal>৳ ০</strong></div>
                        <div class="flex items-center justify-between"><span class="text-muted">ডেলিভারি</span><strong>৳ {{ number_format($deliveryFee) }}</strong></div>
                        <div class="flex items-center justify-between border-t border-ink/10 pt-4 text-base"><span class="font-bold">সর্বমোট</span><strong class="text-lg" data-checkout-total>৳ ০</strong></div>
                    </div>
                    <button class="mt-6 min-h-12 w-full rounded-full bg-orange px-5 py-3 text-sm font-bold text-white transition hover:bg-orange-dark disabled:cursor-not-allowed disabled:opacity-50" type="submit" data-checkout-submit>অর্ডার নিশ্চিত করুন</button>
                    <p class="mt-3 text-center text-xs leading-5 text-muted">অর্ডার নিশ্চিত করার পর আপনার অর্ডার নম্বর দেখানো হবে।</p>
                </aside>
            </form>
        </main>
        <script>window.checkoutCatalog = {{ Illuminate\Support\Js::from($checkoutCatalog) }};</script>
    </body>
</html>
