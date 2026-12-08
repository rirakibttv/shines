@extends('admin.layout')

@section('title', 'পোস্ট')

@section('content')
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div><p class="section-eyebrow">কনটেন্ট ম্যানেজমেন্ট</p><h1 class="mt-2 text-3xl font-bold">পোস্ট</h1><p class="mt-2 text-sm text-muted">লেখা তৈরি, সম্পাদনা এবং প্রকাশ করুন।</p></div>
        <a class="rounded-full bg-orange px-5 py-3 text-sm font-bold text-white hover:bg-orange-dark" href="{{ route('admin.posts.create') }}">+ নতুন পোস্ট</a>
    </div>
    <form class="mt-6 flex flex-wrap gap-3 rounded-2xl border border-ink/10 bg-white p-4" method="GET">
        <input class="form-input min-w-56 flex-1" name="search" value="{{ request('search') }}" placeholder="পোস্ট খুঁজুন">
        <select class="form-input w-44" name="status"><option value="">সব অবস্থা</option><option value="draft" @selected(request('status') === 'draft')>ড্রাফট</option><option value="published" @selected(request('status') === 'published')>প্রকাশিত</option></select>
        <button class="rounded-xl bg-ink px-5 py-3 text-sm font-bold text-white" type="submit">ফিল্টার</button>
    </form>
    <section class="mt-5 overflow-hidden rounded-2xl border border-ink/10 bg-white">
        <div class="overflow-x-auto"><table class="admin-table"><thead><tr><th>শিরোনাম</th><th>স্ট্যাটাস</th><th>তারিখ</th><th class="text-right">কাজ</th></tr></thead><tbody>
            @forelse ($posts as $post)
                <tr><td><strong>{{ $post->title }}</strong><small class="block text-muted">/blog/{{ $post->slug }}</small></td><td><span class="status-pill {{ $post->status === 'published' ? 'status-positive' : 'status-neutral' }}">{{ $post->status === 'published' ? 'প্রকাশিত' : 'ড্রাফট' }}</span></td><td>{{ $post->updated_at->format('d M Y') }}</td><td><div class="flex justify-end gap-3"><a class="font-semibold text-orange" href="{{ route('admin.posts.edit', $post) }}">সম্পাদনা</a>@if ($post->status === 'published')<a class="font-semibold text-muted" href="{{ route('blog.show', $post->slug) }}" target="_blank" rel="noreferrer">দেখুন ↗</a>@endif<form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('এই পোস্টটি মুছে ফেলবেন?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">মুছুন</button></form></div></td></tr>
            @empty
                <tr><td colspan="4" class="py-12 text-center text-muted">এখনো কোনো পোস্ট নেই। নতুন পোস্ট তৈরি করুন।</td></tr>
            @endforelse
        </tbody></table></div>
        <div class="border-t border-ink/10 px-5 py-4">{{ $posts->links() }}</div>
    </section>
@endsection
