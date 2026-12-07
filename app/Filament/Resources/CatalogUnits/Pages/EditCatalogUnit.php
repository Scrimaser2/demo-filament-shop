<?php

namespace App\Filament\Resources\CatalogUnits\Pages;

use App\Filament\Resources\CatalogUnits\CatalogUnitResource;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CatalogUnitModel;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\DB;

class EditCatalogUnit extends EditRecord
{
    protected static string $resource = CatalogUnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (CatalogUnitModel $record): bool => DB::table('catalog_products')->where('unit', $record->name)->exists())
                ->tooltip('Единицу можно удалить, когда она не назначена товарам.'),
        ];
    }
}
