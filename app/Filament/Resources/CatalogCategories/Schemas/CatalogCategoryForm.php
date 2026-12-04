<?php

namespace App\Filament\Resources\CatalogCategories\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CatalogCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Категория')->columns(2)->schema([
                    TextInput::make('name')->label('Название')->required()->maxLength(120),
                    TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true)->maxLength(140),
                    Select::make('parent_id')->label('Родительская категория')->relationship('parent', 'name')->searchable()->preload(),
                    TextInput::make('position')->label('Позиция')->numeric()->integer()->minValue(0)->default(0)->required(),
                    Textarea::make('description')->label('Описание')->rows(4)->columnSpanFull(),
                    Toggle::make('published')->label('Опубликована')->default(true),
                ]),
            ]);
    }
}
