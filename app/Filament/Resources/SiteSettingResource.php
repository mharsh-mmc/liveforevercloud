<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('key')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('label')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('group')
                            ->options([
                                'general' => 'General',
                                'styling' => 'Styling',
                                'social' => 'Social Media',
                                'seo' => 'SEO',
                                'contact' => 'Contact',
                            ])
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->options([
                                'text' => 'Text',
                                'textarea' => 'Textarea',
                                'rich_text' => 'Rich Text',
                                'image' => 'Image',
                                'color' => 'Color',
                                'number' => 'Number',
                                'boolean' => 'Boolean',
                                'select' => 'Select',
                            ])
                            ->required()
                            ->reactive(),
                        Forms\Components\Textarea::make('description')
                            ->maxLength(500),
                        Forms\Components\TextInput::make('sort_order')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(2),
                
                Forms\Components\Section::make('Value')
                    ->schema([
                        Forms\Components\TextInput::make('value')
                            ->visible(fn ($get) => in_array($get('type'), ['text', 'number']))
                            ->required(fn ($get) => in_array($get('type'), ['text', 'number'])),
                        Forms\Components\Textarea::make('value')
                            ->visible(fn ($get) => $get('type') === 'textarea')
                            ->required(fn ($get) => $get('type') === 'textarea'),
                        Forms\Components\RichEditor::make('value')
                            ->visible(fn ($get) => $get('type') === 'rich_text')
                            ->required(fn ($get) => $get('type') === 'rich_text'),
                        Forms\Components\FileUpload::make('value')
                            ->image()
                            ->directory('site-settings')
                            ->visible(fn ($get) => $get('type') === 'image')
                            ->required(fn ($get) => $get('type') === 'image'),
                        Forms\Components\ColorPicker::make('value')
                            ->visible(fn ($get) => $get('type') === 'color')
                            ->required(fn ($get) => $get('type') === 'color'),
                        Forms\Components\Toggle::make('value')
                            ->visible(fn ($get) => $get('type') === 'boolean')
                            ->required(fn ($get) => $get('type') === 'boolean'),
                        Forms\Components\Textarea::make('options')
                            ->helperText('JSON format for select options: {"option1": "Label 1", "option2": "Label 2"}')
                            ->visible(fn ($get) => $get('type') === 'select'),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('label')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'gray',
                        'styling' => 'info',
                        'social' => 'success',
                        'seo' => 'warning',
                        'contact' => 'primary',
                    }),
                Tables\Columns\TextColumn::make('type')
                    ->badge(),
                Tables\Columns\TextColumn::make('value')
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
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'general' => 'General',
                        'styling' => 'Styling',
                        'social' => 'Social Media',
                        'seo' => 'SEO',
                        'contact' => 'Contact',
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
            ->defaultSort('sort_order');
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
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }
}
