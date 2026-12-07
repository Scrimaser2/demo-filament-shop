<?php

namespace App\Filament\Resources\CatalogBrands\Pages;

use App\Filament\Resources\CatalogBrands\CatalogBrandResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCatalogBrands extends ListRecords
{
    protected static string $resource = CatalogBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
