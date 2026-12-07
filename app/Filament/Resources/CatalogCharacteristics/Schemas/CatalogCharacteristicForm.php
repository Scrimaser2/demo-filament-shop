<?php

namespace App\Filament\Resources\CatalogCharacteristics\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CatalogCharacteristicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Характеристика')->columnSpanFull()->columns(2)->schema([
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(120),
                TextInput::make('unit')->label('Единица значения')->placeholder('мм, кг, Вт')->maxLength(32),
                TextInput::make('position')->label('Позиция')->numeric()->integer()->minValue(0)->default(0)->required(),
            ]),
        ]);
    }
}
