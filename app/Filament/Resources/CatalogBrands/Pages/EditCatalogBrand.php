<?php

namespace App\Filament\Resources\CatalogBrands\Pages;

use App\Filament\Resources\CatalogBrands\CatalogBrandResource;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\BrandModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatalogBrand extends EditRecord
{
    protected static string $resource = CatalogBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (BrandModel $record): bool => $record->products()->exists())
                ->tooltip('Сначала назначьте товарам другой бренд.'),
        ];
    }
}
