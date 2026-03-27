<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog;

use Bambamboole\FilamentBlog\Filament\Resources\PostResource;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Pboivin\FilamentPeek\FilamentPeekPlugin;

class FilamentBlogPlugin implements Plugin
{
    protected ?string $navigationGroup = 'Content';

    protected ?string $navigationIcon = 'heroicon-o-document-text';

    protected ?int $navigationSort = null;

    public function getId(): string
    {
        return 'filament-blog';
    }

    public function navigationGroup(?string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): ?string
    {
        return $this->navigationGroup;
    }

    public function navigationIcon(?string $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function getNavigationIcon(): ?string
    {
        return $this->navigationIcon;
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort;
    }

    public function register(Panel $panel): void
    {
        $panel->resources([
            PostResource::class,
        ]);

        $hasFilamentPeek = collect($panel->getPlugins())
            ->contains(fn (Plugin $plugin): bool => $plugin instanceof FilamentPeekPlugin);

        if (! $hasFilamentPeek) {
            $panel->plugin(FilamentPeekPlugin::make());
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }
}
