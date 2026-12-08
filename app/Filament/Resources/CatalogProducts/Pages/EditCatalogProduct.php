<?php

namespace App\Filament\Resources\CatalogProducts\Pages;

use App\Filament\Resources\CatalogProducts\CatalogProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatalogProduct extends EditRecord
{
    protected static string $resource = CatalogProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        $this->dispatch('catalog-product-saved');
    }
}
