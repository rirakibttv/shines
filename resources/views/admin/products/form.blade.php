@extends('admin.layout')

@section('title', $product->exists ? 'পণ্য সম্পাদনা' : 'নতুন পণ্য')

@section('content')
    <div class="mb-7"><a class="text-sm font-semibold text-muted hover:text-orange" href="{{ route('admin.products.index') }}">← পণ্যের তালিকা</a><p class="section-eyebrow mt-6">ক্যাটালগ</p><h1 class="mt-2 text-3xl font-bold">{{ $product->exists ? 'পণ্য সম্পাদনা' : 'নতুন পণ্য যোগ করুন' }}</h1></div>
    <form class="max-w-4xl rounded-3xl border border-ink/10 bg-white p-5 sm:p-8" method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf @if ($product->exists) @method('PUT') @endif
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="form-field sm:col-span-2">পণ্যের নাম<input class="form-input" name="name" value="{{ old('name', $product->name) }}" required maxlength="255"></label>
            <label class="form-field">Slug<input class="form-input" name="slug" value="{{ old('slug', $product->slug) }}" required maxlength="255" placeholder="amigo-product-name"></label>
            <label class="form-field">SKU<input class="form-input" name="sku" value="{{ old('sku', $product->sku) }}" required maxlength="100" placeholder="AMG-XXXX"></label>
            <label class="form-field">ক্যাটাগরি<select class="form-input" name="category" required>@foreach (['car-wash' => 'কার ওয়াশ', 'polish' => 'শাইন ও পলিশ', 'tyre' => 'টায়ার কেয়ার', 'bike' => 'বাইক কেয়ার'] as $value => $label)<option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $label }}</option>@endforeach</select></label>
            <label class="form-field">প্যাক সাইজ<input class="form-input" name="size_label" value="{{ old('size_label', $product->size_label) }}" maxlength="80" placeholder="৫০০ মিলি"></label>
            <label class="form-field">বিক্রয় মূল্য (৳)<input class="form-input" type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" step="1"></label>
            <label class="form-field">আগের মূল্য (ঐচ্ছিক)<input class="form-input" type="number" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" min="0" step="1"></label>
            @unless ($product->exists)<label class="form-field">প্রারম্ভিক স্টক<input class="form-input" type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" step="1"></label>@endunless
            <label class="form-field">ব্যাজ<input class="form-input" name="badge" value="{{ old('badge', $product->badge) }}" maxlength="80" placeholder="বেস্ট সেলার"></label>
            <label class="form-field sm:col-span-2">ছবির URL <span class="text-muted">(ঐচ্ছিক)</span><input class="form-input" type="url" name="image_url" value="{{ old('image_url', $product->image_url) }}" maxlength="2048" placeholder="https://...">@if ($product->image_url)<img class="mt-3 h-24 w-24 rounded-xl object-cover" src="{{ $product->image_url }}" alt="পণ্যের ছবি" loading="lazy">@endif</label>
            <label class="form-field sm:col-span-2">বর্ণনা<textarea class="form-input resize-y" name="description" rows="4" maxlength="5000">{{ old('description', $product->description) }}</textarea></label>
            <div class="flex flex-wrap gap-5 sm:col-span-2"><label class="inline-flex items-center gap-2 text-sm font-semibold"><input class="accent-orange" type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))>সাইটে বিক্রির জন্য সক্রিয়</label><label class="inline-flex items-center gap-2 text-sm font-semibold"><input class="accent-orange" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured ?? false))>হোমপেজে ফিচার্ড</label></div>
        </div>
        <div class="mt-7 flex flex-wrap gap-3"><button class="rounded-full bg-orange px-6 py-3 text-sm font-bold text-white hover:bg-orange-dark">{{ $product->exists ? 'পরিবর্তন সংরক্ষণ' : 'পণ্য যোগ করুন' }}</button><a class="rounded-full border border-ink/15 px-6 py-3 text-sm font-bold" href="{{ route('admin.products.index') }}">বাতিল</a></div>
    </form>
@endsection
