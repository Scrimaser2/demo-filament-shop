<?php

namespace App\Filament\Resources\CatalogCategories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CatalogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Категория')->columnSpanFull()->columns(2)->schema([
                    TextInput::make('name')
                        ->label('Название')
                        ->required()
                        ->maxLength(120)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                    TextInput::make('slug')
                        ->label('URL')
                        ->readOnly()
                        ->dehydrated()
                        ->maxLength(140)
                        ->helperText('Сформируется из названия при сохранении.'),
                    Select::make('parent_id')->label('Родительская категория')->relationship('parent', 'name')->searchable()->preload(),
                    TextInput::make('position')->label('Позиция')->numeric()->integer()->minValue(0)->default(0)->required(),
                    Textarea::make('description')
                        ->label('Описание')
                        ->rows(4)
                        ->dehydrateStateUsing(fn (?string $state): string => $state ?? '')
                        ->columnSpanFull(),
                    Toggle::make('published')->label('Опубликована')->default(true),
                ]),
            ]);
    }
}
