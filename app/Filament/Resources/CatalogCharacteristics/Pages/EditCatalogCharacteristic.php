<?php

namespace App\Filament\Resources\CatalogCharacteristics\Pages;

use App\Filament\Resources\CatalogCharacteristics\CatalogCharacteristicResource;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CharacteristicModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatalogCharacteristic extends EditRecord
{
    protected static string $resource = CatalogCharacteristicResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (CharacteristicModel $record): bool => $record->productValues()->exists())
                ->tooltip('Сначала удалите характеристику у товаров.'),
        ];
    }
}
