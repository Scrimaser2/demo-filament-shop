<?php

namespace App\Filament\Resources\CatalogProducts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CatalogProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Карточка товара')->columns(2)->schema([
                    TextInput::make('name')->label('Название')->required()->maxLength(160),
                    TextInput::make('slug')->label('URL')->required()->unique(ignoreRecord: true)->maxLength(180),
                    TextInput::make('sku')->label('Артикул')->required()->unique(ignoreRecord: true)->maxLength(80),
                    Select::make('category_id')->label('Категория')->relationship('category', 'name')->required()->searchable()->preload(),
                    Textarea::make('description')->label('Описание')->required()->rows(4)->columnSpanFull(),
                ]),
                Section::make('Цена и наличие')->columns(2)->schema([
                    TextInput::make('price_minor')->label('Цена, копейки')->numeric()->integer()->minValue(1)->required(),
                    TextInput::make('old_price_minor')->label('Старая цена, копейки')->numeric()->integer()->minValue(1)->rules(['gt:price_minor']),
                    TextInput::make('currency')->label('Валюта')->default('RUB')->required()->length(3),
                    TextInput::make('unit')->label('Единица измерения')->required()->maxLength(24),
                    TextInput::make('stock')->label('Остаток')->numeric()->integer()->minValue(0)->required(),
                    TextInput::make('image')->label('URL изображения')->url()->nullable(),
                    Toggle::make('published')->label('Опубликован')->default(false),
                    Toggle::make('featured')->label('Рекомендуемый'),
                ]),
            ]);
    }
}
