<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Http\Controllers;

use Bambamboole\FilamentBlog\Models\Post;
use Illuminate\Contracts\View\View;

class BlogController
{
    public function index(): View
    {
        $posts = Post::query()
            ->with(['tags', 'author', 'media'])
            ->published()
            ->orderByDesc('published_at')
            ->paginate(config('filament-blog.pagination.per_page', 10));

        return view('filament-blog::blog.index', ['posts' => $posts]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->with(['tags', 'author', 'media'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('filament-blog::blog.show', ['post' => $post]);
    }
}
