<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', ['posts' => $posts]);
    }

    public function create(): View
    {
        return view('admin.posts.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['author_id'] = $request->user()->id;
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;
        Post::query()->create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'পোস্টটি সংরক্ষণ করা হয়েছে।');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $validated = $request->validate($this->rules($post));
        $validated['published_at'] = $validated['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'পোস্টটি আপডেট হয়েছে।');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'পোস্টটি মুছে ফেলা হয়েছে।');
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(?Post $post = null): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash:ascii', Rule::unique('posts', 'slug')->ignore($post)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:50000'],
            'cover_image_url' => ['nullable', 'url', 'starts_with:https://,http://', 'max:2048'],
            'status' => ['required', 'in:draft,published'],
        ];
    }
}
