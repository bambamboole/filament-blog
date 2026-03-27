<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Services;

use Bambamboole\FilamentBlog\Http\Controllers\BlogController;
use Bambamboole\FilamentBlog\Http\Controllers\TagController;
use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;
use Illuminate\Support\Facades\Route;
use Spatie\ResponseCache\Middlewares\FlexibleCacheResponse;

class FilamentBlogService
{
    /** @return class-string<Post> */
    public function model(): string
    {
        return config('filament-blog.model', Post::class);
    }

    /** @return class-string<Tag> */
    public function tagModel(): string
    {
        return config('filament-blog.tag_model', Tag::class);
    }

    /** @return array<string> */
    public function cacheMiddleware(): array
    {
        $config = config('filament-blog.cache', [
            'enabled' => false,
            'lifetime' => 3600,
            'grace' => 900,
        ]);

        if (! $config['enabled']) {
            return [];
        }

        return [FlexibleCacheResponse::for($config['lifetime'], $config['grace'])];
    }

    public function routes(): void
    {
        $prefix = config('filament-blog.routing.prefix', 'blog');
        $tagPrefix = config('filament-blog.routing.tag_prefix', 'tags');
        $middleware = config('filament-blog.routing.middleware', ['web']);

        Route::middleware($middleware)->group(function () use ($prefix, $tagPrefix): void {
            Route::middleware($this->cacheMiddleware())->group(function () use ($prefix, $tagPrefix): void {
                Route::get($prefix, [BlogController::class, 'index'])->name('filament-blog.index');
                Route::get("{$prefix}/{slug}", [BlogController::class, 'show'])->name('filament-blog.show');
                Route::get("{$tagPrefix}/{slug}", TagController::class)->name('filament-blog.tag');
            });
        });
    }
}
