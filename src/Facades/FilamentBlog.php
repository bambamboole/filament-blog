<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Facades;

use Bambamboole\FilamentBlog\Services\FilamentBlogService;
use Illuminate\Support\Facades\Facade;

/**
 * @method static string model()
 * @method static string tagModel()
 * @method static void routes()
 *
 * @see FilamentBlogService
 */
class FilamentBlog extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FilamentBlogService::class;
    }
}
