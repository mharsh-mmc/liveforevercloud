<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Get;
use Filament\Forms\Set;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Site Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Setting Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('key')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Unique identifier for this setting'),
                                
                                Select::make('type')
                                    ->options([
                                        'text' => 'Text',
                                        'textarea' => 'Text Area',
                                        'number' => 'Number',
                                        'boolean' => 'Boolean/Toggle',
                                        'image' => 'Image',
                                        'color' => 'Color',
                                        'select' => 'Select',
                                    ])
                                    ->required()
                                    ->default('text'),
                            ]),
                        
                        Select::make('group')
                            ->options([
                                'general' => 'General',
                                'styling' => 'Styling',
                                'seo' => 'SEO',
                                'social' => 'Social Media',
                                'contact' => 'Contact Information',
                                'advanced' => 'Advanced',
                            ])
                            ->required()
                            ->default('general'),
                        
                        Textarea::make('description')
                            ->rows(2)
                            ->helperText('Description of what this setting controls'),
                    ])
                    ->collapsible(),

                Section::make('Setting Value')
                    ->schema([
                        Forms\Components\Placeholder::make('value_placeholder')
                            ->content(function (Get $get) {
                                $type = $get('type');
                                
                                return match($type) {
                                    'text' => 'Use the "Value" field below for text input',
                                    'textarea' => 'Use the "Value" field below for longer text',
                                    'number' => 'Use the "Value" field below for numeric input',
                                    'boolean' => 'Use the toggle below for true/false values',
                                    'image' => 'Use the file upload below for images',
                                    'color' => 'Use the color picker below',
                                    'select' => 'Use the select field below',
                                    default => 'Configure the value based on the selected type'
                                };
                            }),
                        
                        TextInput::make('value')
                            ->visible(fn (Get $get) => in_array($get('type'), ['text', 'number']))
                            ->required(fn (Get $get) => $get('type') === 'text'),
                        
                        Textarea::make('value')
                            ->visible(fn (Get $get) => $get('type') === 'textarea')
                            ->rows(4),
                        
                        Toggle::make('value')
                            ->visible(fn (Get $get) => $get('type') === 'boolean')
                            ->label('Enabled'),
                        
                        FileUpload::make('value')
                            ->visible(fn (Get $get) => $get('type') === 'image')
                            ->image()
                            ->directory('settings')
                            ->visibility('public'),
                        
                        ColorPicker::make('value')
                            ->visible(fn (Get $get) => $get('type') === 'color'),
                        
                        Select::make('value')
                            ->visible(fn (Get $get) => $get('type') === 'select')
                            ->options([
                                'option1' => 'Option 1',
                                'option2' => 'Option 2',
                                'option3' => 'Option 3',
                            ])
                            ->searchable(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'gray',
                        'styling' => 'blue',
                        'seo' => 'green',
                        'social' => 'purple',
                        'contact' => 'orange',
                        'advanced' => 'red',
                        default => 'gray',
                    })
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('value')
                    ->limit(50)
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'general' => 'General',
                        'styling' => 'Styling',
                        'seo' => 'SEO',
                        'social' => 'Social Media',
                        'contact' => 'Contact Information',
                        'advanced' => 'Advanced',
                    ]),
                
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'text' => 'Text',
                        'textarea' => 'Text Area',
                        'number' => 'Number',
                        'boolean' => 'Boolean',
                        'image' => 'Image',
                        'color' => 'Color',
                        'select' => 'Select',
                    ]),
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
            ->defaultSort('group', 'asc');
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
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}