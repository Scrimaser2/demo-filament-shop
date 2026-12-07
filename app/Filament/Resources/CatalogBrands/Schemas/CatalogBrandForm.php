<?php

namespace App\Filament\Resources\CatalogBrands\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CatalogBrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Бренд')->columnSpanFull()->columns(2)->schema([
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(120)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                TextInput::make('slug')->label('Слаг')->readOnly()->dehydrated()->maxLength(140),
                TextInput::make('position')->label('Позиция')->numeric()->integer()->minValue(0)->default(0)->required(),
            ]),
        ]);
    }
}
