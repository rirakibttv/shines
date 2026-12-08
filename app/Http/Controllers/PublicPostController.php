<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\StoreSetting;
use Illuminate\View\View;

class PublicPostController extends Controller
{
    public function index(): View
    {
        return view('blog.index', [
            'posts' => Post::query()->published()->latest('published_at')->paginate(12),
            'brandName' => StoreSetting::valueFor('brand_name'),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->status === 'published' && $post->published_at !== null && $post->published_at->isPast(), 404);

        return view('blog.show', ['post' => $post, 'brandName' => StoreSetting::valueFor('brand_name')]);
    }
}
