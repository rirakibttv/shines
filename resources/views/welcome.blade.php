<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f8f6f1">
        <meta name="description" content="{{ $storeSettings['brand_name'] }} কার ও বাইকের যত্নে বিশ্বস্ত পছন্দ। সহজে অর্ডার করুন আপনার পছন্দের কার-কেয়ার পণ্য।">
        <title>{{ $storeSettings['brand_name'] }} — {{ $storeSettings['tagline'] }}</title>
        <link rel="preconnect" href="https://www.amigoshines.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Hind+Siliguri:wght@400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-paper font-sans text-ink antialiased">
        <div class="announcement-bar flex items-center justify-center gap-2 px-4 py-2 text-center text-xs font-semibold tracking-wide text-white sm:text-sm">
            <span aria-hidden="true">✦</span>
            <span>{{ $storeSettings['announcement'] }}</span>
            <span class="announcement-divider" aria-hidden="true">·</span>
            <span>অর্ডার করতে কল করুন <a class="underline underline-offset-2" href="tel:{{ $storeSettings['contact_phone'] }}">{{ $storeSettings['contact_phone'] }}</a></span>
        </div>

        <header class="site-header sticky top-0 z-30 border-b border-ink/10 bg-paper/95 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
                <a href="{{ route('home') }}" class="brand-lockup inline-flex shrink-0 items-center gap-2" aria-label="Amigo Shines হোম">
                    <span class="brand-mark grid h-10 w-10 place-items-center rounded-full bg-orange text-white" aria-hidden="true">
                        <svg viewBox="0 0 32 32" class="h-6 w-6" fill="none"><path d="m16 2.8 3.3 9.1 9.1-3.3-5.8 7.4 7.4 5.8-9.7-.4-.4 9.7-5.8-7.4-7.4 5.8 3.3-9.1-9.1-3.3 9.7.4.4-9.7 5.8 7.4L22.2 5l-6.2 2.3Z" fill="currentColor"/></svg>
                    </span>
                    <span class="leading-none"><span class="block text-[1.35rem] font-extrabold tracking-tight">amigo</span><span class="mt-1 block text-[.57rem] font-bold uppercase tracking-[.31em] text-muted">shines</span></span>
                </a>

                <nav class="hidden items-center gap-8 text-sm font-semibold md:flex" aria-label="প্রধান মেনু">
                    <a class="nav-link" href="{{ route('home') }}">হোম</a>
                    <a class="nav-link" href="#categories">ক্যাটাগরি</a>
                    <a class="nav-link" href="#products">সব পণ্য</a>
                    <a class="nav-link" href="#about">আমাদের সম্পর্কে</a>
                    <a class="nav-link" href="{{ route('blog.index') }}">লেখা</a>
                </nav>

                <div class="header-actions flex shrink-0 items-center gap-2 sm:gap-3">
                    @auth
                        <a class="hidden text-sm font-semibold text-muted transition hover:text-orange md:inline" href="{{ route('account.orders.index') }}">আমার অর্ডার</a>
                        @if (auth()->user()->is_admin)
                            <a class="hidden text-sm font-semibold text-orange lg:inline" href="{{ route('admin.dashboard') }}">অ্যাডমিন প্যানেল</a>
                        @endif
                    @else
                        <a class="hidden text-sm font-semibold text-muted transition hover:text-orange md:inline" href="{{ route('login') }}">কাস্টমার লগইন</a>
                        <a class="hidden text-sm font-semibold text-orange lg:inline" href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a>
                    @endauth
                    <label class="search-box hidden items-center gap-2 rounded-full border border-ink/10 bg-white px-4 py-2.5 lg:flex">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.7"/><path d="m16 16 4.3 4.3"/></svg>
                        <input class="w-32 bg-transparent text-xs outline-none placeholder:text-muted" data-search-input type="search" placeholder="পণ্য খুঁজুন" aria-label="পণ্য খুঁজুন">
                    </label>
                    <button class="cart-trigger relative inline-flex h-11 items-center gap-2 rounded-full bg-ink px-4 text-sm font-semibold text-white transition hover:bg-orange" type="button" data-open-cart aria-label="কার্ট খুলুন">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.7a2 2 0 0 0 2-1.6L21.5 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                        <span class="hidden sm:inline">কার্ট</span>
                        <span class="cart-count grid min-h-5 min-w-5 place-items-center rounded-full bg-orange px-1 text-[.65rem] font-bold leading-none" data-cart-count>0</span>
                    </button>
                </div>
            </div>
            <div class="border-t border-ink/5 px-5 py-2.5 md:hidden">
                <label class="flex items-center gap-2 rounded-full bg-white px-4 py-2.5">
                    <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.7"/><path d="m16 16 4.3 4.3"/></svg>
                    <input class="w-full bg-transparent text-sm outline-none placeholder:text-muted" data-search-input type="search" placeholder="পণ্য খুঁজুন" aria-label="পণ্য খুঁজুন">
                </label>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2 border-t border-ink/5 px-5 py-2.5 text-xs font-semibold lg:hidden">
                @auth
                    <a class="text-muted hover:text-orange" href="{{ route('account.orders.index') }}">আমার অর্ডার</a>
                    @if (auth()->user()->is_admin)
                        <a class="text-orange hover:underline" href="{{ route('admin.dashboard') }}">অ্যাডমিন প্যানেল</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-muted hover:text-orange" type="submit">লগআউট</button></form>
                @else
                    <a class="text-muted hover:text-orange" href="{{ route('login') }}">কাস্টমার লগইন</a>
                    <a class="text-orange hover:underline" href="{{ route('admin.login') }}">অ্যাডমিন লগইন</a>
                @endauth
            </div>
        </header>

        <main>
            <section class="hero-shell overflow-hidden px-5 py-12 sm:px-8 sm:py-16 lg:py-20">
                <div class="hero-panel relative mx-auto grid max-w-7xl items-center overflow-hidden rounded-[2rem] px-7 py-10 sm:px-12 lg:min-h-[480px] lg:grid-cols-[1.02fr_.98fr] lg:px-16 lg:py-12">
                    <div class="hero-copy relative z-10 max-w-xl">
                        <p class="hero-kicker mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-[.12em] text-white/90 sm:text-sm"><span class="h-1.5 w-1.5 rounded-full bg-orange-400"></span> যত্ন হোক প্রতিটি যাত্রায়</p>
                        <h1 class="max-w-[620px] text-[2.6rem] font-bold leading-[1.15] tracking-tight text-white sm:text-5xl lg:text-[3.7rem]">চকচকে থাকুক<br><span class="text-orange-300">প্রতিটি যাত্রা।</span></h1>
                        <p class="mt-5 max-w-md text-base leading-8 text-white/75 sm:text-lg">গাড়ি ও বাইকের পরিচর্যায় বেছে নিন Amigo Shines-এর যত্নে তৈরি কার-কেয়ার পণ্য।</p>
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <a href="#products" class="inline-flex min-h-12 items-center gap-3 rounded-full bg-orange px-6 py-3 text-sm font-bold text-white shadow-lg shadow-black/10 transition hover:-translate-y-0.5 hover:bg-orange-dark">পণ্য দেখুন <span aria-hidden="true">↗</span></a>
                            <a href="#about" class="inline-flex min-h-12 items-center gap-2 px-2 py-3 text-sm font-semibold text-white/85 transition hover:text-white"><span class="grid h-8 w-8 place-items-center rounded-full border border-white/30 text-xs">▶</span> আমাদের গল্প</a>
                        </div>
                        <div class="mt-10 flex flex-wrap items-center gap-x-7 gap-y-3 border-t border-white/15 pt-5 text-xs font-medium text-white/75 sm:text-sm">
                            <span class="inline-flex items-center gap-2"><span class="text-orange-300">✓</span> দেশজুড়ে ডেলিভারি</span>
                            <span class="inline-flex items-center gap-2"><span class="text-orange-300">✓</span> যত্নে তৈরি ফর্মুলা</span>
                        </div>
                    </div>
                    <div class="hero-visual relative mx-auto mt-8 flex min-h-[250px] w-full max-w-lg items-center justify-center lg:mt-0 lg:min-h-[390px]">
                        <div class="hero-orbit hero-orbit-one absolute h-[220px] w-[220px] rounded-full sm:h-[300px] sm:w-[300px] lg:h-[360px] lg:w-[360px]"></div>
                        <div class="hero-orbit hero-orbit-two absolute h-[176px] w-[176px] rounded-full sm:h-[242px] sm:w-[242px] lg:h-[292px] lg:w-[292px]"></div>
                        <div class="hero-glow absolute h-40 w-40 rounded-full bg-orange/70 blur-[75px] sm:h-56 sm:w-56"></div>
                        <div class="hero-product relative z-10 grid h-56 w-56 place-items-center rounded-[2rem] bg-paper shadow-2xl shadow-black/30 sm:h-72 sm:w-72 lg:h-[330px] lg:w-[330px]" role="img" aria-label="{{ $featuredProduct?->name ?? 'Amigo Shines কার-কেয়ার পণ্য' }}">
                            <svg viewBox="0 0 300 300" class="h-[88%] w-[88%]" aria-hidden="true" fill="none"><circle cx="150" cy="150" r="144" fill="#e9e6dd"/><ellipse cx="150" cy="255" rx="71" ry="11" fill="#c9c7be"/><path d="M128 82V61h44v21c0 9 5 16 15 22 19 11 29 28 29 52v70c0 15-11 26-26 26h-80c-15 0-26-11-26-26v-70c0-24 10-41 29-52 10-6 15-13 15-22Z" fill="#f8f6ef" stroke="#253831" stroke-width="5"/><path d="M124 43h52a5 5 0 0 1 5 5v13h-62V48a5 5 0 0 1 5-5Z" fill="#253831"/><path d="M97 155h106v57H97z" fill="#253831"/><path d="M97 201h106v14H97z" fill="#e85f35"/><text x="150" y="179" fill="#fff" font-family="Arial,sans-serif" font-size="19" font-weight="700" text-anchor="middle">AMIGO</text><text x="150" y="195" fill="#d8dfd7" font-family="Arial,sans-serif" font-size="8" font-weight="700" letter-spacing="3" text-anchor="middle">SHINES</text></svg>
                        </div>
                        <div class="hero-float-card absolute bottom-2 left-0 z-20 rounded-2xl border border-white/70 bg-white px-4 py-3 shadow-xl sm:bottom-8 sm:left-4">
                            <p class="text-[.62rem] font-bold uppercase tracking-[.15em] text-muted">গাড়ির যত্নে</p><p class="mt-1 max-w-48 text-sm font-bold text-ink">{{ $featuredProduct?->name ?? 'Amigo Shines' }}</p><p class="mt-1 text-xs font-semibold text-orange">৳ {{ number_format($featuredProduct?->price ?? 0) }} <span class="font-normal text-muted">· {{ $featuredProduct?->size_label }}</span></p>
                        </div>
                        <span class="hero-sparkle absolute right-3 top-8 z-10 text-4xl text-orange-300" aria-hidden="true">✦</span>
                        <span class="hero-sparkle absolute bottom-10 right-10 z-10 text-xl text-white/80" aria-hidden="true">✧</span>
                    </div>
                </div>
            </section>

            <section id="categories" class="mx-auto max-w-7xl px-5 pb-14 sm:px-8 sm:pb-20">
                <div class="mb-7 flex items-end justify-between gap-4">
                    <div><p class="section-eyebrow">যা খুঁজছেন</p><h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">ক্যাটাগরি থেকে বেছে নিন</h2></div>
                    <a href="#products" class="hidden text-sm font-semibold text-orange hover:text-orange-dark sm:inline-flex">সব পণ্য দেখুন <span class="ml-2" aria-hidden="true">→</span></a>
                </div>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                    <button class="category-tile group" type="button" data-filter="car-wash"><span class="category-icon category-icon-wash">✦</span><span class="category-copy"><span class="block font-bold">কার ওয়াশ</span><span class="mt-1 block text-xs text-muted">পরিষ্কার ও সতেজ</span></span><span class="category-arrow" aria-hidden="true">↗</span></button>
                    <button class="category-tile group" type="button" data-filter="polish"><span class="category-icon category-icon-polish">✧</span><span class="category-copy"><span class="block font-bold">শাইন ও পলিশ</span><span class="mt-1 block text-xs text-muted">উজ্জ্বল ফিনিশ</span></span><span class="category-arrow" aria-hidden="true">↗</span></button>
                    <button class="category-tile group" type="button" data-filter="tyre"><span class="category-icon category-icon-tyre">◉</span><span class="category-copy"><span class="block font-bold">টায়ার কেয়ার</span><span class="mt-1 block text-xs text-muted">নির্ভরযোগ্য সুরক্ষা</span></span><span class="category-arrow" aria-hidden="true">↗</span></button>
                    <button class="category-tile group" type="button" data-filter="bike"><span class="category-icon category-icon-bike">⌁</span><span class="category-copy"><span class="block font-bold">বাইক কেয়ার</span><span class="mt-1 block text-xs text-muted">প্রতিদিনের পরিচর্যা</span></span><span class="category-arrow" aria-hidden="true">↗</span></button>
                </div>
            </section>

            <section id="products" class="product-section px-5 py-14 sm:px-8 sm:py-20">
                <div class="mx-auto max-w-7xl">
                    <div class="mb-8 flex flex-col gap-5 sm:mb-10 sm:flex-row sm:items-end sm:justify-between">
                        <div><p class="section-eyebrow">আপনার গাড়ির জন্য</p><h2 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">পছন্দের কার-কেয়ার পণ্য</h2><p class="mt-2 text-sm text-muted">প্রতিদিনের যত্নে আপনার প্রয়োজনীয় সবকিছু।</p></div>
                        <div class="filter-list flex flex-wrap gap-2" aria-label="পণ্য ফিল্টার">
                            <button class="filter-chip is-active" type="button" data-filter="all">সব পণ্য</button>
                            <button class="filter-chip" type="button" data-filter="car-wash">কার ওয়াশ</button>
                            <button class="filter-chip" type="button" data-filter="polish">পলিশ</button>
                            <button class="filter-chip" type="button" data-filter="tyre">টায়ার</button>
                            <button class="filter-chip" type="button" data-filter="bike">বাইক</button>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-2 sm:gap-5 lg:grid-cols-4" data-product-grid>
                        @foreach ($products as $product)
                            <article class="product-card group" data-product-card data-category="{{ $product->category }}" data-name="{{ mb_strtolower($product->name.' '.$product->category_label) }}">
                                <div class="product-image-wrap relative overflow-hidden rounded-2xl">
                                    @if ($product->badge)
                                        <span class="product-badge absolute left-3 top-3 z-10 rounded-full px-3 py-1 text-[.62rem] font-bold sm:left-4 sm:top-4 sm:text-xs">{{ $product->badge }}</span>
                                    @endif
                                    <div class="product-image-button block w-full">
                                        @if ($product->image_url)
                                            <img class="product-image aspect-square w-full object-cover transition duration-500 group-hover:scale-[1.04]" src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                                        @else
                                            <div class="product-placeholder aspect-square w-full" role="img" aria-label="{{ $product->name }}">
                                                @if ($product->category === 'tyre')
                                                    <svg viewBox="0 0 160 160" aria-hidden="true" class="h-24 w-24 sm:h-32 sm:w-32" fill="none"><circle cx="80" cy="80" r="52" stroke="currentColor" stroke-width="17"/><circle cx="80" cy="80" r="28" stroke="currentColor" stroke-width="5"/><path d="M80 28v24m0 56v24M28 80h24m56 0h24M43 43l17 17m40 40 17 17m0-74-17 17M60 100l-17 17" stroke="currentColor" stroke-width="5" stroke-linecap="round"/></svg>
                                                @else
                                                    <svg viewBox="0 0 160 160" aria-hidden="true" class="h-24 w-24 sm:h-32 sm:w-32" fill="none"><ellipse cx="80" cy="143" rx="40" ry="6" fill="#c9c7be"/><path d="M67 37V25h26v12c0 6 3 10 9 14 11 7 17 17 17 31v43c0 9-7 16-16 16H57c-9 0-16-7-16-16V82c0-14 6-24 17-31 6-4 9-8 9-14Z" fill="#f8f6ef" stroke="#253831" stroke-width="4"/><path d="M65 15h30v12H65z" fill="#253831"/><path d="M48 82h64v36H48z" fill="#253831"/><path d="M48 110h64v8H48z" fill="#e85f35"/><text x="80" y="100" fill="#fff" font-family="Arial,sans-serif" font-size="12" font-weight="700" text-anchor="middle">AMIGO</text></svg>
                                                @endif
                                                <span class="mt-3 text-xs font-bold uppercase tracking-[.18em] sm:text-sm">{{ $product->category_label }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    <button class="quick-add absolute bottom-3 right-3 grid h-10 w-10 place-items-center rounded-full bg-white text-ink shadow-md transition hover:bg-orange hover:text-white sm:bottom-4 sm:right-4" type="button" data-add-to-cart data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-image="{{ $product->image_url ?? '' }}" aria-label="{{ $product->name }} কার্টে যোগ করুন"><span aria-hidden="true">+</span></button>
                                </div>
                                <div class="px-1 pt-4 sm:px-2 sm:pt-5">
                                    <p class="text-[.62rem] font-bold uppercase tracking-[.11em] text-orange sm:text-[.68rem]">{{ $product->category_label }} <span class="mx-1 text-ink/20">·</span> {{ $product->size_label }}</p>
                                    <h3 class="mt-2 min-h-10 text-sm font-semibold leading-5 text-ink sm:min-h-12 sm:text-base">{{ $product->name }}</h3>
                                    <div class="mt-3 flex flex-wrap items-center gap-x-2 gap-y-1">
                                        <span class="text-sm font-extrabold sm:text-base">৳ {{ number_format($product->price) }}</span>
                                        @if ($product->compare_at_price)
                                            <span class="text-xs text-muted line-through">৳ {{ number_format($product->compare_at_price) }}</span>
                                        @endif
                                    </div>
                                    <button class="add-to-cart mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-ink/15 px-4 text-xs font-bold transition hover:border-ink hover:bg-ink hover:text-white sm:min-h-11 sm:text-sm" type="button" data-add-to-cart data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price }}" data-image="{{ $product->image_url ?? '' }}"><span aria-hidden="true">+</span> কার্টে যোগ করুন</button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <p class="hidden py-12 text-center text-sm text-muted" data-empty-results>এই খোঁজে কোনো পণ্য পাওয়া যায়নি। অন্য শব্দ দিয়ে চেষ্টা করুন।</p>
                    <div class="mt-10 text-center"><a class="inline-flex items-center gap-2 rounded-full border border-ink/20 px-6 py-3 text-sm font-bold transition hover:bg-ink hover:text-white" href="https://www.amigoshines.com/shop/" target="_blank" rel="noreferrer">সব পণ্য দেখুন <span aria-hidden="true">↗</span></a></div>
                </div>
            </section>

            <section id="about" class="mx-auto grid max-w-7xl items-center gap-10 px-5 py-16 sm:px-8 sm:py-24 lg:grid-cols-[.85fr_1.15fr] lg:gap-20">
                <div class="about-art relative mx-auto w-full max-w-md overflow-hidden rounded-[2rem] p-8 sm:p-10">
                    <span class="about-stamp absolute right-7 top-7 grid h-20 w-20 place-items-center rounded-full border border-white/50 text-center text-[.62rem] font-bold uppercase leading-4 tracking-[.13em] text-white">made with<br>care<br>in BD</span>
                    <div class="about-product-art relative z-10 mx-auto grid aspect-square w-4/5 place-items-center rounded-3xl shadow-2xl" aria-hidden="true"><span class="grid h-28 w-28 place-items-center rounded-full bg-white/90 text-5xl text-orange shadow-xl">✦</span></div>
                    <div class="mt-5 flex items-center justify-between text-white"><span class="text-xs font-semibold uppercase tracking-[.18em]">Amigo Shines</span><span class="text-xl" aria-hidden="true">✦</span></div>
                </div>
                <div class="max-w-xl">
                    <p class="section-eyebrow">আমাদের কথা</p>
                    <h2 class="mt-3 text-3xl font-bold leading-tight tracking-tight sm:text-4xl">আপনার গাড়ির যত্নে,<br>আমরা আছি পাশে।</h2>
                    <p class="mt-5 text-base leading-8 text-muted">Amigo Shines গাড়ি ও বাইকের পরিচর্যার জন্য তৈরি করে সহজে ব্যবহারযোগ্য কার-কেয়ার পণ্য। প্রতিটি যাত্রায় পরিচ্ছন্নতা আর উজ্জ্বলতার আনন্দ ছড়িয়ে দেওয়াই আমাদের লক্ষ্য।</p>
                    <div class="mt-8 grid grid-cols-2 gap-4">
                        <div class="about-stat"><span class="block text-2xl font-extrabold text-orange">সহজ</span><span class="mt-1 block text-xs text-muted sm:text-sm">ব্যবহার ও পরিচর্যা</span></div>
                        <div class="about-stat"><span class="block text-2xl font-extrabold text-orange">বাংলাদেশি</span><span class="mt-1 block text-xs text-muted sm:text-sm">স্থানীয় ব্র্যান্ড</span></div>
                    </div>
                    <a href="https://www.amigoshines.com/about/" target="_blank" rel="noreferrer" class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-ink transition hover:text-orange">আরও জানুন <span aria-hidden="true">→</span></a>
                </div>
            </section>

            <section class="promise-band px-5 py-10 sm:px-8">
                <div class="mx-auto grid max-w-7xl grid-cols-2 gap-5 sm:grid-cols-4 sm:gap-8">
                    <div class="promise-item"><span class="promise-icon" aria-hidden="true">↗</span><span><strong class="block text-sm">সারা দেশে ডেলিভারি</strong><small class="mt-1 block text-xs text-white/60">আপনার ঠিকানায় পৌঁছে দিই</small></span></div>
                    <div class="promise-item"><span class="promise-icon" aria-hidden="true">♡</span><span><strong class="block text-sm">যত্নে তৈরি</strong><small class="mt-1 block text-xs text-white/60">গাড়ি ও বাইকের পরিচর্যায়</small></span></div>
                    <div class="promise-item"><span class="promise-icon" aria-hidden="true">৳</span><span><strong class="block text-sm">সাশ্রয়ী পছন্দ</strong><small class="mt-1 block text-xs text-white/60">বাজেটের ভেতরে গুণগত যত্ন</small></span></div>
                    <div class="promise-item"><span class="promise-icon" aria-hidden="true">☎</span><span><strong class="block text-sm">সহজে যোগাযোগ</strong><small class="mt-1 block text-xs text-white/60">সাহায্যে আমরা পাশে</small></span></div>
                </div>
            </section>
        </main>

        <footer class="footer-shell px-5 py-12 sm:px-8 sm:py-16">
            <div class="mx-auto grid max-w-7xl gap-10 sm:grid-cols-2 lg:grid-cols-[1.3fr_.7fr_1fr]">
                <div>
                    <a href="{{ route('home') }}" class="brand-lockup inline-flex items-center gap-2 text-white" aria-label="Amigo Shines হোম"><span class="grid h-10 w-10 place-items-center rounded-full bg-orange text-white" aria-hidden="true">✦</span><span class="leading-none"><span class="block text-[1.35rem] font-extrabold tracking-tight">amigo</span><span class="mt-1 block text-[.57rem] font-bold uppercase tracking-[.31em] text-white/50">shines</span></span></a>
                    <p class="mt-5 max-w-sm text-sm leading-7 text-white/60">গাড়ি ও বাইকের প্রতিদিনের যত্নে Amigo Shines-এর কার-কেয়ার সংগ্রহ।</p>
                </div>
                <div><h2 class="text-sm font-bold text-white">দ্রুত লিংক</h2><div class="mt-4 flex flex-col gap-3 text-sm text-white/60"><a class="footer-link" href="#products">সব পণ্য</a><a class="footer-link" href="#categories">ক্যাটাগরি</a><a class="footer-link" href="#about">আমাদের সম্পর্কে</a><a class="footer-link" href="{{ route('blog.index') }}">লেখা ও পরামর্শ</a></div></div>
                <div><h2 class="text-sm font-bold text-white">যোগাযোগ</h2><div class="mt-4 flex flex-col gap-3 text-sm text-white/60"><a class="footer-link" href="tel:{{ $storeSettings['contact_phone'] }}">ফোন: {{ $storeSettings['contact_phone'] }}</a>@if ($storeSettings['contact_email'] !== '')<a class="footer-link" href="mailto:{{ $storeSettings['contact_email'] }}">{{ $storeSettings['contact_email'] }}</a>@endif<p>{{ $storeSettings['address'] }}</p><a class="footer-link" href="https://www.amigoshines.com/contact/" target="_blank" rel="noreferrer">আমাদের সাথে কথা বলুন ↗</a></div></div>
            </div>
            <div class="mx-auto mt-10 flex max-w-7xl flex-col gap-3 border-t border-white/10 pt-5 text-xs text-white/40 sm:flex-row sm:items-center sm:justify-between"><span>© {{ now()->year }} {{ $storeSettings['brand_name'] }}. সর্বস্বত্ব সংরক্ষিত।</span><span>বাংলাদেশে তৈরি, আপনার যাত্রার জন্য।</span></div>
        </footer>

        <div class="cart-overlay" data-cart-overlay></div>
        <aside class="cart-drawer" data-cart-drawer aria-labelledby="cart-title" aria-hidden="true">
            <div class="flex items-center justify-between border-b border-ink/10 px-5 py-5 sm:px-7">
                <div><p class="section-eyebrow">আপনার পছন্দ</p><h2 class="mt-1 text-xl font-bold" id="cart-title">শপিং কার্ট <span class="text-muted" data-cart-count-label>(0)</span></h2></div>
                <button class="grid h-10 w-10 place-items-center rounded-full bg-paper text-xl transition hover:bg-ink hover:text-white" type="button" data-close-cart aria-label="কার্ট বন্ধ করুন">×</button>
            </div>
            <div class="cart-items flex-1 overflow-auto px-5 py-4 sm:px-7" data-cart-items><div class="cart-empty py-16 text-center"><span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-paper text-2xl" aria-hidden="true">🛒</span><p class="mt-5 font-bold">আপনার কার্ট এখনো খালি</p><p class="mt-2 text-sm text-muted">পছন্দের পণ্য যোগ করে কেনাকাটা শুরু করুন।</p><button class="mt-6 rounded-full bg-ink px-6 py-3 text-sm font-bold text-white" type="button" data-close-cart>পণ্য দেখুন</button></div></div>
            <div class="border-t border-ink/10 px-5 py-5 sm:px-7">
                <div class="mb-4 flex items-center justify-between text-sm"><span class="font-semibold text-muted">মোট</span><strong class="text-lg" data-cart-total>৳ ০</strong></div>
                <a class="checkout-button pointer-events-none block rounded-full bg-orange px-5 py-4 text-center text-sm font-bold text-white opacity-50 transition hover:bg-orange-dark" href="{{ route('checkout.show') }}" data-checkout data-url="{{ route('checkout.show') }}" aria-disabled="true">চেকআউটে যান ↗</a>
                <p class="mt-3 text-center text-[.68rem] leading-5 text-muted">নিরাপদে অর্ডার সম্পন্ন করতে চেকআউটে যান।</p>
            </div>
        </aside>

        <div class="toast-message" data-toast role="status" aria-live="polite">পণ্যটি কার্টে যোগ হয়েছে</div>
    </body>
</html>
