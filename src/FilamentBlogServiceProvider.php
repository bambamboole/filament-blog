<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog;

use Bambamboole\FilamentBlog\Services\FilamentBlogService;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentBlogServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-blog';

    public static string $viewNamespace = 'filament-blog';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->publishConfigFile()
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->askToStarRepoOnGitHub('bambamboole/filament-blog');
            });

        $configFileName = $package->shortName();

        if (file_exists($package->basePath("/../config/{$configFileName}.php"))) {
            $package->hasConfigFile();
        }

        if (file_exists($package->basePath('/../database/migrations'))) {
            $package->hasMigrations($this->getMigrations());
        }

        if (file_exists($package->basePath('/../resources/views'))) {
            $package->hasViews(static::$viewNamespace);
        }
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(FilamentBlogService::class, fn (): FilamentBlogService => new FilamentBlogService);
    }

    public function packageBooted(): void
    {
        $this->registerFeed();
    }

    protected function registerFeed(): void
    {
        $feedConfig = config('filament-blog.feed', []);

        if (! ($feedConfig['enabled'] ?? false)) {
            return;
        }

        $model = config('filament-blog.model');

        config()->set('feed.feeds.blog', [
            'items' => [$model, 'getFeedItems'],
            'url' => $feedConfig['url'] ?? '/rss',
            'title' => $feedConfig['title'] ?? 'Blog RSS Feed',
            'description' => $feedConfig['description'] ?? '',
            'language' => $feedConfig['language'] ?? 'en-US',
            'format' => $feedConfig['format'] ?? 'atom',
            'view' => 'feed::'.($feedConfig['format'] ?? 'atom'),
            'image' => $feedConfig['image'] ?? '',
            'type' => '',
            'contentType' => '',
        ]);
    }

    /** @return array<string> */
    protected function getMigrations(): array
    {
        return [
            'add_excerpt_to_pages_table',
            'create_tags_table',
            'create_page_tag_table',
        ];
    }
}
