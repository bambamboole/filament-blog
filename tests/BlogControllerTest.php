<?php

declare(strict_types=1);

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;

it('shows published posts on index', function () {
    Post::factory()->published()->create(['title' => 'Published Post']);
    Post::factory()->draft()->create(['title' => 'Draft Post']);

    $response = $this->get(route('filament-blog.index'));

    $response->assertOk()
        ->assertSee('Published Post')
        ->assertDontSee('Draft Post');
});

it('paginates posts on index', function () {
    Post::factory()->published()->count(15)->create();

    $response = $this->get(route('filament-blog.index'));

    $response->assertOk();
});

it('shows a single published post', function () {
    $post = Post::factory()->published()->create([
        'title' => 'My Post',
        'slug' => 'my-post',
        'excerpt' => 'Post excerpt',
    ]);

    $response = $this->get(route('filament-blog.show', 'my-post'));

    $response->assertOk()
        ->assertSee('My Post');
});

it('returns 404 for draft post', function () {
    Post::factory()->draft()->create(['slug' => 'draft-post']);

    $response = $this->get(route('filament-blog.show', 'draft-post'));

    $response->assertNotFound();
});

it('returns 404 for non-existent post', function () {
    $response = $this->get(route('filament-blog.show', 'does-not-exist'));

    $response->assertNotFound();
});

it('shows posts filtered by tag', function () {
    $tag = Tag::factory()->create(['name' => 'Laravel', 'slug' => 'laravel']);
    $taggedPost = Post::factory()->published()->create(['title' => 'Tagged Post']);
    $untaggedPost = Post::factory()->published()->create(['title' => 'Untagged Post']);

    $taggedPost->tags()->attach($tag);

    $response = $this->get(route('filament-blog.tag', 'laravel'));

    $response->assertOk()
        ->assertSee('Tagged Post')
        ->assertDontSee('Untagged Post');
});

it('returns 404 for non-existent tag', function () {
    $response = $this->get(route('filament-blog.tag', 'does-not-exist'));

    $response->assertNotFound();
});
