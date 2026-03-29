<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages;

use Bambamboole\FilamentBlog\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Pboivin\FilamentPeek\Pages\Concerns\HasPreviewModal;

class EditPost extends EditRecord
{
    use HasPreviewModal;

    protected static string $resource = PostResource::class;

    protected function getPreviewModalView(): ?string
    {
        return 'filament-blog::preview';
    }

    protected function getPreviewModalDataRecordKey(): string
    {
        return 'post';
    }

    #[\Override]
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview')
                ->label('Preview')
                ->action(fn () => $this->openPreviewModal()),
            Actions\DeleteAction::make(),
        ];
    }
}
