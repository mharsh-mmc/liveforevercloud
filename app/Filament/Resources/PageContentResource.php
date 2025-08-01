<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageContentResource\Pages;
use App\Models\PageContent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PageContentResource extends Resource
{
    protected static ?string $model = PageContent::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Page Content';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Content Details')
                    ->schema([
                        Forms\Components\TextInput::make('page_key')
                            ->required()
                            ->maxLength(255)
                            ->datalist([
                                'welcome',
                                'about',
                                'contact',
                                'privacy',
                                'terms',
                                'dashboard',
                            ]),
                        Forms\Components\TextInput::make('section_key')
                            ->required()
                            ->maxLength(255)
                            ->datalist([
                                'hero',
                                'features',
                                'testimonials',
                                'cta',
                                'header',
                                'footer',
                            ]),
                        Forms\Components\TextInput::make('content_key')
                            ->required()
                            ->maxLength(255)
                            ->datalist([
                                'title',
                                'subtitle',
                                'description',
                                'image',
                                'button_text',
                                'button_url',
                            ]),
                        Forms\Components\TextInput::make('label')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(500),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Content Value')
                    ->schema([
                        Forms\Components\Select::make('content_type')
                            ->options([
                                'text' => 'Text',
                                'textarea' => 'Textarea',
                                'rich_text' => 'Rich Text',
                                'image' => 'Image',
                                'color' => 'Color',
                                'url' => 'URL',
                            ])
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('content_value')
                            ->visible(fn ($get) => in_array($get('content_type'), ['text', 'url']))
                            ->required(fn ($get) => in_array($get('content_type'), ['text', 'url'])),
                        Forms\Components\Textarea::make('content_value')
                            ->visible(fn ($get) => $get('content_type') === 'textarea')
                            ->required(fn ($get) => $get('content_type') === 'textarea'),
                        Forms\Components\RichEditor::make('content_value')
                            ->visible(fn ($get) => $get('content_type') === 'rich_text')
                            ->required(fn ($get) => $get('content_type') === 'rich_text'),
                        Forms\Components\FileUpload::make('content_value')
                            ->image()
                            ->directory('page-content')
                            ->visible(fn ($get) => $get('content_type') === 'image')
                            ->required(fn ($get) => $get('content_type') === 'image'),
                        Forms\Components\ColorPicker::make('content_value')
                            ->visible(fn ($get) => $get('content_type') === 'color')
                            ->required(fn ($get) => $get('content_type') === 'color'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page_key')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                Tables\Columns\TextColumn::make('section_key')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('secondary'),
                Tables\Columns\TextColumn::make('content_key')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('content_type')
                    ->badge(),
                Tables\Columns\TextColumn::make('content_value')
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('page_key')
                    ->options([
                        'welcome' => 'Welcome',
                        'about' => 'About',
                        'contact' => 'Contact',
                        'privacy' => 'Privacy',
                        'terms' => 'Terms',
                        'dashboard' => 'Dashboard',
                    ]),
                Tables\Filters\SelectFilter::make('content_type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Textarea',
                        'rich_text' => 'Rich Text',
                        'image' => 'Image',
                        'color' => 'Color',
                        'url' => 'URL',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('page_key')
            ->groups([
                Tables\Grouping\Group::make('page_key')
                    ->label('Page'),
                Tables\Grouping\Group::make('section_key')
                    ->label('Section'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPageContents::route('/'),
            'create' => Pages\CreatePageContent::route('/create'),
            'edit' => Pages\EditPageContent::route('/{record}/edit'),
        ];
    }
}
