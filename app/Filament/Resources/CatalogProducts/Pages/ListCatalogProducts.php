<?php

namespace App\Filament\Resources\CatalogProducts\Pages;

use App\Filament\Resources\CatalogProducts\CatalogProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCatalogProducts extends ListRecords
{
    protected static string $resource = CatalogProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
