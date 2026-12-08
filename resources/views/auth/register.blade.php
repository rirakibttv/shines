<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>নতুন অ্যাকাউন্ট — Amigo Shines</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="grid min-h-screen place-items-center bg-paper px-5 py-10 font-sans text-ink">
        <main class="w-full max-w-md rounded-3xl border border-ink/10 bg-white p-6 shadow-xl sm:p-9">
            <a class="brand-lockup inline-flex items-center gap-2" href="{{ route('home') }}"><span class="grid h-10 w-10 place-items-center rounded-full bg-orange text-white">✦</span><span class="leading-none"><strong class="block text-xl">amigo</strong><small class="mt-1 block text-[.58rem] font-bold uppercase tracking-[.3em] text-muted">shines</small></span></a>
            <p class="section-eyebrow mt-8">নতুন সদস্য</p><h1 class="mt-2 text-3xl font-bold">অ্যাকাউন্ট তৈরি করুন</h1>
            @if ($errors->any())<div class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>@endif
            <form class="mt-6 space-y-4" method="POST" action="{{ route('register.store') }}">
                @csrf
                <label class="form-field">আপনার নাম<input name="name" value="{{ old('name') }}" autocomplete="name" required class="form-input" placeholder="পূর্ণ নাম"></label>
                <label class="form-field">ইমেইল<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="form-input" placeholder="name@example.com"></label>
                <label class="form-field">মোবাইল নম্বর<input name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" pattern="01[3-9][0-9]{8}" required class="form-input" placeholder="01XXXXXXXXX"></label>
                <label class="form-field">পাসওয়ার্ড<input name="password" type="password" autocomplete="new-password" minlength="8" required class="form-input" placeholder="কমপক্ষে ৮ অক্ষর"></label>
                <label class="form-field">পাসওয়ার্ড নিশ্চিত করুন<input name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required class="form-input" placeholder="আবার লিখুন"></label>
                <button class="min-h-12 w-full rounded-full bg-ink px-5 py-3 text-sm font-bold text-white transition hover:bg-orange" type="submit">অ্যাকাউন্ট খুলুন</button>
            </form>
            <p class="mt-6 text-center text-sm text-muted">আগে থেকেই অ্যাকাউন্ট আছে? <a class="font-bold text-orange" href="{{ route('login') }}">লগইন করুন</a></p>
        </main>
    </body>
</html>
