<!DOCTYPE html>
<html lang="bn">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $post->title }} — {{ $brandName }}</title>
        <meta name="description" content="{{ $post->excerpt }}">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-paper font-sans text-ink">
        <header class="border-b border-ink/10 bg-white"><div class="mx-auto flex max-w-4xl items-center justify-between px-5 py-5"><a class="text-lg font-extrabold" href="{{ route('home') }}">{{ $brandName }}</a><a class="text-sm font-semibold text-orange" href="{{ route('blog.index') }}">← সব লেখা</a></div></header>
        <main class="mx-auto max-w-4xl px-5 py-12"><article class="rounded-3xl border border-ink/10 bg-white p-6 sm:p-10">
            <p class="text-sm text-muted">{{ $post->published_at->format('d M Y') }}</p><h1 class="mt-3 text-3xl font-bold sm:text-4xl">{{ $post->title }}</h1>
            @if ($post->excerpt)<p class="mt-5 text-lg leading-8 text-muted">{{ $post->excerpt }}</p>@endif
            @if ($post->cover_image_url)<img class="mt-7 max-h-[480px] w-full rounded-2xl object-cover" src="{{ $post->cover_image_url }}" alt="{{ $post->title }}">@endif
            <div class="mt-8 whitespace-pre-line text-base leading-8">{{ $post->body }}</div>
        </article></main>
    </body>
</html>
