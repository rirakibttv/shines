@extends('admin.layout')

@section('title', 'সাইট সেটিংস')

@section('content')
    <div class="mb-6"><p class="section-eyebrow">স্টোর কনফিগারেশন</p><h1 class="mt-2 text-3xl font-bold">সাইট সেটিংস</h1><p class="mt-2 text-sm text-muted">এখানে পরিবর্তন করলে স্টোরফ্রন্ট ও চেকআউটেও তা প্রয়োগ হবে।</p></div>
    <form class="max-w-4xl space-y-7 rounded-3xl border border-ink/10 bg-white p-5 sm:p-8" method="POST" action="{{ route('admin.settings.update') }}">
        @csrf @method('PUT')
        <section><h2 class="text-lg font-bold">ব্র্যান্ড ও যোগাযোগ</h2><div class="mt-4 grid gap-5 sm:grid-cols-2">
            <label class="form-field">ওয়েবসাইটের নাম<input class="form-input" name="brand_name" value="{{ old('brand_name', $settings['brand_name']) }}" required maxlength="100"></label>
            <label class="form-field">স্লোগান<input class="form-input" name="tagline" value="{{ old('tagline', $settings['tagline']) }}" required maxlength="160"></label>
            <label class="form-field sm:col-span-2">ঘোষণা বার<input class="form-input" name="announcement" value="{{ old('announcement', $settings['announcement']) }}" required maxlength="200"></label>
            <label class="form-field">যোগাযোগ ফোন<input class="form-input" name="contact_phone" inputmode="numeric" value="{{ old('contact_phone', $settings['contact_phone']) }}" required></label>
            <label class="form-field">যোগাযোগ ইমেইল<input class="form-input" type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}"></label>
            <label class="form-field sm:col-span-2">ব্যবসার ঠিকানা<textarea class="form-input min-h-24" name="address" required maxlength="500">{{ old('address', $settings['address']) }}</textarea></label>
        </div></section>
        <section class="border-t border-ink/10 pt-6"><h2 class="text-lg font-bold">ডেলিভারি ও পেমেন্ট</h2><div class="mt-4 grid gap-5 sm:grid-cols-2">
            <label class="form-field">ডেলিভারি চার্জ (৳)<input class="form-input" type="number" min="0" max="5000" name="delivery_fee" value="{{ old('delivery_fee', $settings['delivery_fee']) }}" required></label>
            <label class="form-field">bKash গ্রহণ নম্বর<input class="form-input" name="bkash_number" inputmode="numeric" value="{{ old('bkash_number', $settings['bkash_number']) }}" required></label>
            <label class="form-field">কম স্টক সতর্কতার সীমা<input class="form-input" type="number" min="0" max="100000" name="low_stock_threshold" value="{{ old('low_stock_threshold', $settings['low_stock_threshold']) }}" required><small class="text-muted">এই সংখ্যা বা তার কম হলে স্টক পাতায় লাল সতর্কতা দেখাবে।</small></label>
        </div></section>
        <div class="border-t border-ink/10 pt-5"><button class="rounded-full bg-orange px-6 py-3 text-sm font-bold text-white hover:bg-orange-dark" type="submit">সেটিংস সংরক্ষণ</button></div>
    </form>
@endsection
