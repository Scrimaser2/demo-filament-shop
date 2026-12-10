<?php

namespace App\Filament\Resources\OrderModels;

use App\Filament\Resources\OrderModels\Pages\ListOrderModels;
use App\Filament\Resources\OrderModels\Pages\ViewOrderModel;
use App\Filament\Resources\OrderModels\Pages\CreateOrderModel;
use App\Filament\Resources\OrderModels\Schemas\OrderModelForm;
use App\Filament\Resources\OrderModels\Schemas\OrderModelInfolist;
use App\Filament\Resources\OrderModels\Tables\OrderModelsTable;
use App\Modules\Orders\Infrastructure\Persistence\Eloquent\OrderModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OrderModelResource extends Resource
{
    protected static ?string $model = OrderModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'number';

    protected static ?string $navigationLabel = 'Заказы';

    protected static ?string $modelLabel = 'заказ';

    protected static ?string $pluralModelLabel = 'заказы';

    public static function form(Schema $schema): Schema
    {
        return OrderModelForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return OrderModelInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrderModelsTable::configure($table);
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
            'index' => ListOrderModels::route('/'),
            'create' => CreateOrderModel::route('/create'),
            'view' => ViewOrderModel::route('/{record}'),
        ];
    }
}
