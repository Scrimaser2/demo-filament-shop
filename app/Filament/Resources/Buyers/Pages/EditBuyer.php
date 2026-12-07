<?php

namespace App\Filament\Resources\Buyers\Pages;

use App\Filament\Resources\Buyers\BuyerResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBuyer extends EditRecord
{
    protected static string $resource = BuyerResource::class;

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($record->getAttribute('email') !== $data['email']) {
            $record->setAttribute('email_verified_at', null);
        }

        return parent::handleRecordUpdate($record, $data);
    }
}
