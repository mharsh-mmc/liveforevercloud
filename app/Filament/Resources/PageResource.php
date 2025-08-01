<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Awcodes\FilamentTiptapEditor\TiptapEditor;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Get;
use Filament\Forms\Set;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Page Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, $state) => $set('slug', \Str::slug($state))),
                                
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Auto-generated from title, but you can customize it'),
                            ]),
                        
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(false),
                        
                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->helperText('Order for display (lower numbers appear first)'),
                    ])
                    ->collapsible(),

                Section::make('Content')
                    ->schema([
                        TiptapEditor::make('content')
                            ->profile('default')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Section::make('SEO & Meta')
                    ->schema([
                        TextInput::make('meta_title')
                            ->maxLength(60)
                            ->helperText('Recommended: 50-60 characters'),
                        
                        Textarea::make('meta_description')
                            ->maxLength(160)
                            ->rows(3)
                            ->helperText('Recommended: 150-160 characters'),
                        
                        FileUpload::make('featured_image')
                            ->image()
                            ->directory('pages')
                            ->visibility('public')
                            ->helperText('Featured image for the page'),
                    ])
                    ->collapsible(),

                Section::make('Styling Options')
                    ->schema([
                        ColorPicker::make('styling.heading_color')
                            ->label('Heading Color')
                            ->default('#000000'),
                        
                        Select::make('styling.heading_font_size')
                            ->label('Heading Font Size')
                            ->options([
                                'text-xs' => 'Extra Small',
                                'text-sm' => 'Small',
                                'text-base' => 'Base',
                                'text-lg' => 'Large',
                                'text-xl' => 'Extra Large',
                                'text-2xl' => '2XL',
                                'text-3xl' => '3XL',
                                'text-4xl' => '4XL',
                                'text-5xl' => '5XL',
                            ])
                            ->default('text-2xl'),
                        
                        ColorPicker::make('styling.text_color')
                            ->label('Text Color')
                            ->default('#374151'),
                        
                        Select::make('styling.text_font_size')
                            ->label('Text Font Size')
                            ->options([
                                'text-xs' => 'Extra Small',
                                'text-sm' => 'Small',
                                'text-base' => 'Base',
                                'text-lg' => 'Large',
                                'text-xl' => 'Extra Large',
                            ])
                            ->default('text-base'),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('slug')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}