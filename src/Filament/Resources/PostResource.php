<?php

declare(strict_types=1);
namespace Bambamboole\FilamentBlog\Filament\Resources;

use Bambamboole\FilamentBlog\Filament\Resources\PostResource\Pages;
use Bambamboole\FilamentBlog\FilamentBlogPlugin;
use Bambamboole\FilamentBlog\Models\Post;
use Bambamboole\FilamentPages\Filament\Forms\PageFormSchema;
use Bambamboole\FilamentPages\FilamentPagesPlugin;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $recordTitleAttribute = 'title';

    #[\Override]
    public static function getNavigationIcon(): string|\BackedEnum|null
    {
        return FilamentBlogPlugin::get()->getNavigationIcon();
    }

    #[\Override]
    public static function getNavigationGroup(): ?string
    {
        return FilamentBlogPlugin::get()->getNavigationGroup();
    }

    #[\Override]
    public static function getNavigationSort(): ?int
    {
        return FilamentBlogPlugin::get()->getNavigationSort();
    }

    #[\Override]
    public static function form(Schema $schema): Schema
    {
        $contentSchema = [
            Grid::make(3)->schema([
                Section::make()->columnSpan(2)->schema([
                    TextInput::make('title')
                        ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                            if (!$get('is_slug_changed_manually') && filled($state)) {
                                $set('slug', Str::slug($state));
                            }
                        })
                        ->live(debounce: 300)
                        ->required(),
                    Builder::make('blocks')
                        ->blocks(FilamentPagesPlugin::get()->getBuilderBlocks())
                        ->collapsible()
                        ->columnSpanFull(),
                    Textarea::make('excerpt')
                        ->rows(3)
                        ->required(),
                ]),
                Section::make()->columnStart(3)->columnSpan(1)->schema([
                    TextInput::make('slug')
                        ->afterStateUpdated(function (Set $set): void {
                            $set('is_slug_changed_manually', true);
                        })
                        ->required(),
                    Hidden::make('is_slug_changed_manually')
                        ->default(false)
                        ->dehydrated(false),
                    SpatieMediaLibraryFileUpload::make('featured_image')
                        ->collection('featured-image')
                        ->disk('public')
                        ->image()
                        ->imageEditor(),
                    Select::make('tags')
                        ->relationship('tags', 'name')
                        ->multiple()
                        ->preload()
                        ->createOptionForm([
                            TextInput::make('name')->required(),
                            TextInput::make('slug')->required(),
                        ]),
                    DateTimePicker::make('published_at')
                        ->seconds(false),
                ]),
            ]),
        ];

        return $schema->schema(
            PageFormSchema::wrapInSeoTabs($contentSchema),
        );
    }

    #[\Override]
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('author.name')
                    ->label('Author')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tags.name')
                    ->badge()
                    ->label('Tags'),
                Tables\Columns\TextColumn::make('published_at')
                    ->label('Status')
                    ->formatStateUsing(function (?string $state, Post $record): string {
                        if ($record->isDraft()) {
                            return 'Draft';
                        }

                        if ($record->isScheduled()) {
                            return 'Scheduled';
                        }

                        return 'Published';
                    })
                    ->sortable(),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'published' => 'Published',
                        'draft' => 'Draft',
                        'scheduled' => 'Scheduled',
                    ])
                    ->query(fn (EloquentBuilder $query, array $data) => match ($data['value']) {
                        'published' => $query->whereNotNull('published_at')->where('published_at', '<=', now()),
                        'draft' => $query->whereNull('published_at'),
                        'scheduled' => $query->whereNotNull('published_at')->where('published_at', '>', now()),
                        default => $query,
                    }),
                Tables\Filters\SelectFilter::make('tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    #[\Override]
    public static function getRelations(): array
    {
        return [];
    }

    #[\Override]
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
