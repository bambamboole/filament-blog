# Filament Blog

A blog package for [Filament](https://filamentphp.com), built on top of [filament-pages](https://github.com/bambamboole/filament-pages). Posts are block-based content with SEO, tags, RSS feeds, and live preview out of the box.

## Requirements

- PHP ^8.4
- Filament ^5.0
- [bambamboole/filament-pages](https://github.com/bambamboole/filament-pages) ^0.4

## Installation

```bash
composer require bambamboole/filament-blog
```

Publish and run the migrations:

```bash
php artisan vendor:publish --tag="filament-blog-migrations"
php artisan migrate
```

Optionally publish the config:

```bash
php artisan vendor:publish --tag="filament-blog-config"
```

## Setup

Register the plugin in your Filament panel provider:

```php
use Bambamboole\FilamentBlog\FilamentBlogPlugin;

public function panel(Panel $panel): Panel
{
    return $panel
        ->plugins([
            FilamentBlogPlugin::make(),
        ]);
}
```

Register the frontend routes in `routes/web.php`:

```php
use Bambamboole\FilamentBlog\Facades\FilamentBlog;

FilamentBlog::routes();
```

## Configuration

Set your application's layout so blog views inherit your site's header, footer, and styles:

```php
// config/filament-blog.php
'layout' => 'layouts.app',
```

Other configuration options:

| Option | Default | Description |
|--------|---------|-------------|
| `model` | `Post::class` | Override with a custom Post model |
| `tag_model` | `Tag::class` | Override with a custom Tag model |
| `layout` | `null` | Blade layout the blog views extend |
| `routing.prefix` | `blog` | URL prefix for blog routes |
| `routing.tag_prefix` | `tags` | URL prefix for tag routes |
| `pagination.per_page` | `10` | Posts per page |
| `feed.enabled` | `true` | Enable RSS/Atom feed |
| `cache.enabled` | `false` | Enable response caching |

## Plugin Options

```php
FilamentBlogPlugin::make()
    ->navigationGroup('Content')
    ->navigationIcon('heroicon-o-document-text')
    ->navigationSort(1);
```

## Importing Posts

Posts can be imported from YAML files using the filament-pages import command:

```bash
php artisan filament-pages:import --type=post --path=resources/posts
```

YAML format:

```yaml
title: My Post Title
slug: my-post-title
published_at: '2026-01-15 00:00:00'
excerpt: A brief summary of the post.
blocks:
  -
    type: markdown
    content: |
      The post content in markdown.
```

## Testing

```bash
composer test
```

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
