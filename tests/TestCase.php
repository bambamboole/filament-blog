<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Tests;

use Bambamboole\FilamentBlog\Facades\FilamentBlog;
use Bambamboole\FilamentBlog\FilamentBlogServiceProvider;
use Bambamboole\FilamentBlog\Tests\Fixtures\TestPanelProvider;
use Bambamboole\FilamentPages\FilamentPagesServiceProvider;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\TestCase as Orchestra;
use Pboivin\FilamentPeek\FilamentPeekServiceProvider;
use RalphJSmit\Laravel\SEO\LaravelSEOServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;
use Spatie\ResponseCache\ResponseCacheServiceProvider;

class TestCase extends Orchestra
{
    use LazilyRefreshDatabase;
    use WithWorkbench;

    protected function setUp(): void
    {
        parent::setUp();

        Factory::guessFactoryNamesUsing(
            fn (string $modelName) => match (true) {
                str_starts_with($modelName, 'Bambamboole\\FilamentBlog\\') => 'Bambamboole\\FilamentBlog\\Database\\Factories\\'.class_basename($modelName).'Factory',
                str_starts_with($modelName, 'Bambamboole\\FilamentPages\\') => 'Bambamboole\\FilamentPages\\Database\\Factories\\'.class_basename($modelName).'Factory',
                default => 'Workbench\\Database\\Factories\\'.class_basename($modelName).'Factory',
            }
        );
    }

    protected function getPackageProviders($app): array
    {
        return [
            FilamentPagesServiceProvider::class,
            FilamentBlogServiceProvider::class,
            TestPanelProvider::class,
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            ActionsServiceProvider::class,
            FilamentServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            SchemasServiceProvider::class,
            SupportServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            LivewireServiceProvider::class,
            FilamentPeekServiceProvider::class,
            LaravelSEOServiceProvider::class,
            MediaLibraryServiceProvider::class,
            ResponseCacheServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('database.default', 'testing');
        $app['config']->set('filament-pages.layout_discovery_paths', []);
        $app['config']->set('filament-pages.block_discovery_paths', []);
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);
    }

    protected function defineWebRoutes($router): void
    {
        FilamentBlog::routes();
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../workbench/database/migrations');
    }
}
