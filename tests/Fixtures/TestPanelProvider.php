<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Tests\Fixtures;

use Bambamboole\FilamentBlog\FilamentBlogPlugin;
use Bambamboole\FilamentPages\FilamentPagesPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Panel;
use Filament\PanelProvider;

class TestPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('test')
            ->path('test')
            ->login()
            ->plugins([
                FilamentPagesPlugin::make(),
                FilamentBlogPlugin::make(),
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
