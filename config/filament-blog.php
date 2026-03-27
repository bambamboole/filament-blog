<?php

declare(strict_types=1);
use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentBlog\Models\Tag;

return [

    /*
    |--------------------------------------------------------------------------
    | Post Model
    |--------------------------------------------------------------------------
    |
    | The model class used for blog posts. Override this if you need to
    | extend the default Post model with custom behavior.
    |
    */
    'model' => Post::class,

    /*
    |--------------------------------------------------------------------------
    | Tag Model
    |--------------------------------------------------------------------------
    |
    | The model class used for tags. Override this if you need to
    | extend the default Tag model with custom behavior.
    |
    */
    'tag_model' => Tag::class,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | The Blade layout view that the blog views extend. Set this to your
    | application's main layout, e.g. 'layouts.app'.
    |
    */
    'layout' => null,

    /*
    |--------------------------------------------------------------------------
    | Routing
    |--------------------------------------------------------------------------
    */
    'routing' => [
        'prefix' => 'blog',
        'tag_prefix' => 'tags',
        'middleware' => ['web'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'per_page' => 10,
    ],

    /*
    |--------------------------------------------------------------------------
    | RSS Feed
    |--------------------------------------------------------------------------
    |
    | Configuration for the RSS/Atom feed. The feed is registered
    | automatically with spatie/laravel-feed when enabled.
    |
    */
    'feed' => [
        'enabled' => true,
        'url' => '/rss',
        'title' => 'Blog RSS Feed',
        'description' => '',
        'language' => 'en-US',
        'format' => 'atom',
        'image' => '',
    ],

    /*
    |--------------------------------------------------------------------------
    | Response Cache
    |--------------------------------------------------------------------------
    |
    | Enable response caching via spatie/laravel-responsecache for blog
    | routes. Uses the same cache middleware as filament-pages.
    |
    */
    'cache' => [
        'enabled' => env('FILAMENT_BLOG_CACHE_ENABLED', false),
        'lifetime' => 60 * 60,
        'grace' => 60 * 15,
    ],
];
