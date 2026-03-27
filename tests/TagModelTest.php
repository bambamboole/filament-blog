<?php

declare(strict_types=1);

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;
use Illuminate\Database\QueryException;

it('creates a tag with name and slug', function () {
    $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);

    expect($tag->name)->toBe('Laravel')
        ->and($tag->slug)->toBe('laravel');
});

it('has posts relationship', function () {
    $tag = Tag::factory()->create();
    $post = Post::factory()->published()->create();

    $post->tags()->attach($tag);

    expect($tag->posts)->toHaveCount(1)
        ->and($tag->posts->first()->id)->toBe($post->id);
});

it('enforces unique slug', function () {
    Tag::factory()->create(['slug' => 'laravel']);

    expect(fn () => Tag::factory()->create(['slug' => 'laravel']))
        ->toThrow(QueryException::class);
});
