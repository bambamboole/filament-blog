<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages;

use Bambamboole\FilamentBlog\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
