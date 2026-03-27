<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Models;

use Bambamboole\FilamentBlog\Database\Factories\PostFactory;
use Bambamboole\FilamentPages\Facades\FilamentPages;
use Bambamboole\FilamentPages\Models\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;

/**
 * @property ?string $excerpt
 * @property Carbon $updated_at
 * @property Carbon $created_at
 */
class Post extends Page implements Feedable
{
    protected $table = 'pages';

    protected static string $pageType = 'post';

    #[\Override]
    protected static function booted(): void
    {
        parent::booted();

        static::saving(function (Post $post): void {
            $post->parent_id = null;
        });
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'page_tag', 'page_id', 'tag_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where(function (Builder $q): void {
            $q->whereNull('published_at')->orWhere('published_at', '>', now());
        });
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function (Builder $q) use ($search): void {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('excerpt', 'like', "%{$search}%");
        });
    }

    public function readingTime(int $wordsPerMinute = 250): int
    {
        $wordCount = 0;

        foreach ($this->blocks ?? [] as $block) {
            $data = $block['data'];
            foreach ($data as $value) {
                if (is_string($value)) {
                    $wordCount += str_word_count(strip_tags($value));
                }
            }
        }

        return (int) max(1, ceil($wordCount / $wordsPerMinute));
    }

    public function path(): string
    {
        $prefix = config('filament-blog.routing.prefix', 'blog');

        return "/{$prefix}/{$this->slug}";
    }

    public function getFeaturedImageUrl(): ?string
    {
        return $this->getFirstMediaUrl('featured-image') ?: null;
    }

    #[\Override]
    public function registerMediaCollections(): void
    {
        parent::registerMediaCollections();

        $this->addMediaCollection('featured-image')->singleFile();
    }

    #[\Override]
    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }

    #[\Override]
    public function getDynamicSEOData(): SEOData
    {
        $ogImageUrl = $this->getFeaturedImageUrl()
            ?: $this->getFirstMediaUrl('og-image')
            ?: null;

        if (!$ogImageUrl) {
            $defaultPath = FilamentPages::seoDefaults()['default_og_image'];

            if ($defaultPath) {
                $ogImageUrl = asset($defaultPath);
            }
        }

        return new SEOData(
            title: $this->title,
            description: $this->excerpt,
            image: $ogImageUrl,
            type: 'article',
            published_time: $this->published_at,
            modified_time: $this->updated_at,
            author: $this->author?->name,
        );
    }

    public function toFeedItem(): FeedItem
    {
        return FeedItem::create()
            ->id($this->slug)
            ->title($this->title)
            ->summary($this->excerpt ?? '')
            ->updated($this->updated_at)
            ->link(url($this->path()))
            ->authorName($this->author->name ?? '');
    }

    /** @return Collection<int, static> */
    public static function getFeedItems()
    {
        return static::query()
            ->with('author')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->get();
    }
}
