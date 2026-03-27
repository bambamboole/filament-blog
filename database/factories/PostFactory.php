<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Database\Factories;

use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentPages\Database\Factories\PageFactory;
use Illuminate\Support\Str;

/** @extends PageFactory */
class PostFactory extends PageFactory
{
    protected $model = Post::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence();

        return [
            'type' => 'post',
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => fake()->paragraph(),
            'blocks' => [
                [
                    'type' => 'markdown',
                    'data' => [
                        'content' => implode("\n\n", fake()->paragraphs(5)),
                    ],
                ],
            ],
            'published_at' => fake()->optional(0.8)->dateTimeBetween('-1 year', 'now'),
            'author_id' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (): array => [
            'published_at' => now()->subDay(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'published_at' => null,
        ]);
    }

    public function scheduled(): static
    {
        return $this->state(fn (): array => [
            'published_at' => now()->addWeek(),
        ]);
    }
}
