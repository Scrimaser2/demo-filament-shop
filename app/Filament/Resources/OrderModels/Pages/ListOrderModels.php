<?php

namespace App\Filament\Resources\OrderModels\Pages;

use App\Filament\Resources\OrderModels\OrderModelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrderModels extends ListRecords
{
    protected static string $resource = OrderModelResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Добавить заказ')];
    }
}
