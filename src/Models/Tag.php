<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Models;

use Bambamboole\FilamentBlog\Database\Factories\TagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use HasFactory;

    protected $guarded = [];

    /** @return BelongsToMany<Post, $this> */
    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'page_tag', 'tag_id', 'page_id');
    }

    protected static function newFactory(): TagFactory
    {
        return TagFactory::new();
    }
}
