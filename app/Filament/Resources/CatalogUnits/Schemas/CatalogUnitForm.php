<?php

namespace App\Filament\Resources\CatalogUnits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CatalogUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Единица измерения')->columns(2)->schema([
                TextInput::make('name')->label('Название')->required()->unique(ignoreRecord: true)->maxLength(64),
                TextInput::make('position')->label('Позиция в списке')->numeric()->integer()->minValue(1)->default(1)->required(),
            ]),
        ]);
    }
}
