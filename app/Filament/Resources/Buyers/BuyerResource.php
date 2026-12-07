<?php

namespace App\Filament\Resources\Buyers;

use App\Filament\Resources\Buyers\Pages\EditBuyer;
use App\Filament\Resources\Buyers\Pages\ListBuyers;
use App\Filament\Resources\Buyers\Pages\ViewBuyer;
use App\Filament\Resources\Buyers\Schemas\BuyerInfolist;
use App\Filament\Resources\Buyers\Tables\BuyersTable;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class BuyerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Покупатели';

    protected static ?string $modelLabel = 'покупатель';

    protected static ?string $pluralModelLabel = 'покупатели';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('is_admin', false)->withCount('orders');
    }

    public static function infolist(Schema $schema): Schema
    {
        return BuyerInfolist::configure($schema);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Имя')->required()->maxLength(255),
            TextInput::make('email')
                ->label('Электронная почта')
                ->email()
                ->required()
                ->maxLength(255)
                ->mutateStateForValidationUsing(fn (?string $state): ?string => $state === null ? null : Str::lower($state))
                ->dehydrateStateUsing(fn (?string $state): ?string => $state === null ? null : Str::lower($state))
                ->unique(ignoreRecord: true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return BuyersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBuyers::route('/'),
            'view' => ViewBuyer::route('/{record}'),
            'edit' => EditBuyer::route('/{record}/edit'),
        ];
    }
}
