@extends('admin.layout')

@section('title', $post->exists ? 'পোস্ট সম্পাদনা' : 'নতুন পোস্ট')

@section('content')
    <div class="mb-6"><a class="text-sm font-semibold text-orange" href="{{ route('admin.posts.index') }}">← সব পোস্ট</a><h1 class="mt-3 text-3xl font-bold">{{ $post->exists ? 'পোস্ট সম্পাদনা' : 'নতুন পোস্ট' }}</h1></div>
    <form class="max-w-4xl space-y-5 rounded-3xl border border-ink/10 bg-white p-5 sm:p-8" method="POST" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
        @csrf @if ($post->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="form-field sm:col-span-2">পোস্টের শিরোনাম<input class="form-input" name="title" value="{{ old('title', $post->title) }}" required maxlength="255"></label>
            <label class="form-field">URL slug<input class="form-input" name="slug" value="{{ old('slug', $post->slug) }}" required maxlength="255" pattern="[A-Za-z0-9_-]+"><small class="text-muted">ইংরেজি অক্ষর, সংখ্যা, ড্যাশ বা আন্ডারস্কোর ব্যবহার করুন।</small></label>
            <label class="form-field">অবস্থা<select class="form-input" name="status" required><option value="draft" @selected(old('status', $post->status ?: 'draft') === 'draft')>ড্রাফট</option><option value="published" @selected(old('status', $post->status) === 'published')>এখনই প্রকাশ</option></select></label>
            <label class="form-field sm:col-span-2">সংক্ষিপ্ত পরিচিতি<textarea class="form-input min-h-24" name="excerpt" maxlength="500">{{ old('excerpt', $post->excerpt) }}</textarea></label>
            <label class="form-field sm:col-span-2">কভার ছবির URL<input class="form-input" type="url" name="cover_image_url" value="{{ old('cover_image_url', $post->cover_image_url) }}" placeholder="https://..."></label>
            <label class="form-field sm:col-span-2">পোস্টের লেখা<textarea class="form-input min-h-72" name="body" required maxlength="50000">{{ old('body', $post->body) }}</textarea><small class="text-muted">লাইন ব্রেক রেখে সাধারণ লেখা দিন।</small></label>
        </div>
        <div class="flex flex-wrap gap-3 border-t border-ink/10 pt-5"><button class="rounded-full bg-orange px-6 py-3 text-sm font-bold text-white hover:bg-orange-dark" type="submit">পোস্ট সংরক্ষণ</button><a class="rounded-full border border-ink/15 px-6 py-3 text-sm font-bold" href="{{ route('admin.posts.index') }}">বাতিল</a></div>
    </form>
@endsection
