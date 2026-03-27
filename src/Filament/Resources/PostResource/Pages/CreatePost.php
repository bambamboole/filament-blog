<?php

declare(strict_types=1);

namespace Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages;

use Bambamboole\FilamentBlog\Filament\Resources\PostResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;
}
