<?php

namespace App\Filament\Resources\CatalogCharacteristics\Pages;

use App\Filament\Resources\CatalogCharacteristics\CatalogCharacteristicResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCatalogCharacteristics extends ListRecords
{
    protected static string $resource = CatalogCharacteristicResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
