<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Http\Controllers;

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;
use Illuminate\Contracts\View\View;

class TagController
{
    public function __invoke(string $slug): View
    {
        $tag = Tag::where('slug', $slug)->firstOrFail();

        $posts = Post::query()
            ->with(['tags', 'author', 'media'])
            ->published()
            ->whereHas('tags', fn ($q) => $q->where('tags.id', $tag->id))
            ->orderByDesc('published_at')
            ->paginate(config('filament-blog.pagination.per_page', 10));

        return view('filament-blog::tags.show', ['tag' => $tag, 'posts' => $posts]);
    }
}
