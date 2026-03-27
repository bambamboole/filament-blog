<?php

declare(strict_types=1);

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;
use Bambamboole\FilamentPages\Models\Page;
use Workbench\App\Models\User;

it('has type post by default', function () {
    $post = Post::factory()->create();

    expect($post->type)->toBe('post');
});

it('does not appear in page queries', function () {
    Post::factory()->create(['title' => 'Blog Post']);
    Page::factory()->create(['title' => 'About Page']);

    expect(Page::count())->toBe(1)
        ->and(Page::first()->title)->toBe('About Page')
        ->and(Post::count())->toBe(1)
        ->and(Post::first()->title)->toBe('Blog Post');
});

it('auto-generates slug from title', function () {
    $post = Post::factory()->create(['title' => 'My First Post', 'slug' => null]);

    expect($post->slug)->toBe('my-first-post');
});

it('computes slug_path as /{slug}', function () {
    $post = Post::factory()->create(['slug' => 'hello-world']);

    expect($post->slug_path)->toBe('/hello-world');
});

it('always has parent_id null', function () {
    $page = Page::factory()->create(['slug' => 'parent']);
    $post = Post::factory()->create(['parent_id' => $page->id]);

    expect($post->fresh()->parent_id)->toBeNull();
});

it('can have tags', function () {
    $post = Post::factory()->create();
    $tag = Tag::factory()->create();

    $post->tags()->attach($tag);

    expect($post->tags)->toHaveCount(1)
        ->and($post->tags->first()->id)->toBe($tag->id);
});

it('stores and retrieves excerpt', function () {
    $post = Post::factory()->create(['excerpt' => 'This is a summary']);

    expect($post->fresh()->excerpt)->toBe('This is a summary');
});

it('scopes published posts correctly', function () {
    Post::factory()->published()->create(['title' => 'Published']);
    Post::factory()->draft()->create(['title' => 'Draft']);
    Post::factory()->scheduled()->create(['title' => 'Scheduled']);

    $published = Post::published()->get();

    expect($published)->toHaveCount(1)
        ->and($published->first()->title)->toBe('Published');
});

it('scopes draft posts correctly', function () {
    Post::factory()->published()->create(['title' => 'Published']);
    Post::factory()->draft()->create(['title' => 'Draft']);
    Post::factory()->scheduled()->create(['title' => 'Scheduled']);

    $drafts = Post::draft()->get();

    expect($drafts)->toHaveCount(2);
});

it('calculates reading time from blocks', function () {
    $words = implode(' ', array_fill(0, 500, 'word'));
    $post = Post::factory()->create([
        'blocks' => [
            ['type' => 'markdown', 'data' => ['content' => $words]],
        ],
    ]);

    expect($post->readingTime())->toBe(2);
});

it('returns minimum 1 minute reading time for empty content', function () {
    $post = Post::factory()->create(['blocks' => []]);

    expect($post->readingTime())->toBe(1);
});

it('returns correct path', function () {
    $post = Post::factory()->create(['slug' => 'my-post']);

    expect($post->path())->toBe('/blog/my-post');
});

it('soft deletes posts', function () {
    $post = Post::factory()->create();
    $post->delete();

    expect(Post::count())->toBe(0)
        ->and(Post::withTrashed()->count())->toBe(1);
});

it('generates feed items', function () {
    Post::factory()->published()->count(3)->create();
    Post::factory()->draft()->create();

    $feedItems = Post::getFeedItems();

    expect($feedItems)->toHaveCount(3);
});

it('converts to feed item', function () {
    $post = Post::factory()->published()->create([
        'title' => 'Feed Post',
        'slug' => 'feed-post',
        'excerpt' => 'Feed excerpt',
    ]);

    $feedItem = $post->toFeedItem();

    expect($feedItem->id)->toBe('feed-post')
        ->and($feedItem->title)->toBe('Feed Post')
        ->and($feedItem->summary)->toBe('Feed excerpt');
});

it('sets author_id automatically when authenticated', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $post = Post::factory()->create(['author_id' => null]);

    expect($post->author_id)->toBe($user->id);
});

it('has author relationship', function () {
    $user = User::factory()->create();

    $post = Post::factory()->create(['author_id' => $user->id]);

    expect($post->author->id)->toBe($user->id);
});

it('searches by title and excerpt', function () {
    Post::factory()->create(['title' => 'Laravel Tips', 'excerpt' => 'Some content']);
    Post::factory()->create(['title' => 'Vue Guide', 'excerpt' => 'Frontend stuff']);

    expect(Post::search('Laravel')->count())->toBe(1)
        ->and(Post::search('Frontend')->count())->toBe(1);
});
