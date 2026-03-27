<?php declare(strict_types=1);
namespace Workbench\Database\Seeders;

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Workbench\App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
        ]);

        $laravel = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $filament = Tag::create(['name' => 'Filament', 'slug' => 'filament']);
        $php = Tag::create(['name' => 'PHP', 'slug' => 'php']);

        $post1 = Post::create([
            'title' => 'Getting Started with Filament',
            'slug' => 'getting-started-with-filament',
            'excerpt' => 'Learn how to build admin panels with Filament.',
            'blocks' => [['type' => 'markdown', 'data' => ['content' => "# Getting Started with Filament\n\nFilament is a powerful admin panel framework for Laravel."]]],
            'published_at' => now()->subDays(3),
            'author_id' => $user->id,
        ]);
        $post1->tags()->attach([$filament->id, $laravel->id]);

        $post2 = Post::create([
            'title' => 'PHP 8.4 New Features',
            'slug' => 'php-84-new-features',
            'excerpt' => 'Explore the exciting new features in PHP 8.4.',
            'blocks' => [['type' => 'markdown', 'data' => ['content' => "# PHP 8.4 New Features\n\nPHP 8.4 brings many improvements."]]],
            'published_at' => now()->subDay(),
            'author_id' => $user->id,
        ]);
        $post2->tags()->attach([$php->id]);

        Post::create([
            'title' => 'Upcoming Blog Post',
            'slug' => 'upcoming-blog-post',
            'excerpt' => 'This post is still a draft.',
            'blocks' => [['type' => 'markdown', 'data' => ['content' => "# Upcoming Blog Post\n\nStill working on this one."]]],
            'author_id' => $user->id,
        ]);
    }
}
