<?php

declare(strict_types=1);

use Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages\CreatePost;
use Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages\EditPost;
use Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages\ListPosts;
use Bambamboole\FilamentBlog\Models\Post;
use Workbench\App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can render list page', function () {
    livewire(ListPosts::class)->assertSuccessful();
});

it('can render create page', function () {
    livewire(CreatePost::class)->assertSuccessful();
});

it('can render edit page', function () {
    $post = Post::factory()->create();

    livewire(EditPost::class, ['record' => $post->id])
        ->assertSuccessful();
});

it('can create a post', function () {
    livewire(CreatePost::class)
        ->fillForm([
            'title' => 'New Blog Post',
            'slug' => 'new-blog-post',
            'excerpt' => 'This is a test post',
            'published_at' => now()->toDateTimeString(),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Post::where('slug', 'new-blog-post')->exists())->toBeTrue();
});

it('can edit a post', function () {
    $post = Post::factory()->create();

    livewire(EditPost::class, ['record' => $post->id])
        ->fillForm([
            'title' => 'Updated Title',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($post->fresh()->title)->toBe('Updated Title');
});

it('shows posts in table', function () {
    $posts = Post::factory()->count(3)->create();

    livewire(ListPosts::class)
        ->assertCanSeeTableRecords($posts);
});

it('can search posts by title', function () {
    $post = Post::factory()->create(['title' => 'Searchable Post']);
    Post::factory()->create(['title' => 'Other Post']);

    livewire(ListPosts::class)
        ->searchTable('Searchable')
        ->assertCanSeeTableRecords([$post]);
});
