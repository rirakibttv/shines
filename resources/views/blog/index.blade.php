<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>লেখা ও পরামর্শ — {{ $brandName }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink">
        <header class="border-b border-ink/10 bg-white"><div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5"><a class="text-lg font-extrabold" href="{{ route('home') }}">{{ $brandName }}</a><a class="text-sm font-semibold text-orange" href="{{ route('home') }}">← স্টোরে ফিরুন</a></div></header>
        <main class="mx-auto max-w-6xl px-5 py-12"><p class="section-eyebrow">Amigo Shines জার্নাল</p><h1 class="mt-2 text-4xl font-bold">লেখা ও পরামর্শ</h1>
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($posts as $post)
                    <article class="overflow-hidden rounded-3xl border border-ink/10 bg-white">
                        @if ($post->cover_image_url)<img class="h-48 w-full object-cover" src="{{ $post->cover_image_url }}" alt="{{ $post->title }}">@endif
                        <div class="p-6"><p class="text-xs text-muted">{{ $post->published_at->format('d M Y') }}</p><h2 class="mt-2 text-xl font-bold">{{ $post->title }}</h2><p class="mt-3 line-clamp-3 text-sm leading-7 text-muted">{{ $post->excerpt }}</p><a class="mt-5 inline-flex font-bold text-orange" href="{{ route('blog.show', $post->slug) }}">লেখাটি পড়ুন →</a></div>
                    </article>
                @empty
                    <p class="rounded-2xl border border-ink/10 bg-white p-8 text-muted sm:col-span-2 lg:col-span-3">নতুন লেখা শিগগিরই প্রকাশিত হবে।</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $posts->links() }}</div>
        </main>
    </body>
</html>
