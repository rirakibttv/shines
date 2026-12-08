<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>লগইন — Amigo Shines</title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="grid min-h-screen place-items-center bg-paper px-5 py-10 font-sans text-ink">
        <main class="w-full max-w-md rounded-3xl border border-ink/10 bg-white p-6 shadow-xl sm:p-9">
            <a class="brand-lockup inline-flex items-center gap-2" href="{{ route('home') }}"><span class="grid h-10 w-10 place-items-center rounded-full bg-orange text-white">✦</span><span class="leading-none"><strong class="block text-xl">amigo</strong><small class="mt-1 block text-[.58rem] font-bold uppercase tracking-[.3em] text-muted">shines</small></span></a>
            <p class="section-eyebrow mt-8">স্বাগতম</p><h1 class="mt-2 text-3xl font-bold">আপনার অ্যাকাউন্টে লগইন</h1><p class="mt-2 text-sm text-muted">অর্ডারের আপডেট দেখতে লগইন করুন।</p>
            @if ($errors->any())<div class="mt-5 rounded-xl bg-red-50 p-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>@endif
            <form class="mt-6 space-y-4" method="POST" action="{{ route('login.store') }}">
                @csrf
                <label class="form-field">ইমেইল<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus class="form-input" placeholder="name@example.com"></label>
                <label class="form-field">পাসওয়ার্ড<input name="password" type="password" autocomplete="current-password" required class="form-input" placeholder="আপনার পাসওয়ার্ড"></label>
                <label class="inline-flex items-center gap-2 text-sm text-muted"><input type="checkbox" name="remember" value="1" class="accent-orange"> আমাকে মনে রাখুন</label>
                <button class="min-h-12 w-full rounded-full bg-ink px-5 py-3 text-sm font-bold text-white transition hover:bg-orange" type="submit">লগইন</button>
            </form>
            <p class="mt-6 text-center text-sm text-muted">নতুন এখানে? <a class="font-bold text-orange" href="{{ route('register') }}">অ্যাকাউন্ট খুলুন</a></p>
        </main>
    </body>
</html>
