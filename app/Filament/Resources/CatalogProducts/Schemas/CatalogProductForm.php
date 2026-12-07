<?php

namespace App\Filament\Resources\CatalogProducts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\CatalogUnitModel;
use Illuminate\Support\Str;

class CatalogProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Карточка товара')->columns(2)->schema([
                    TextInput::make('name')
                        ->label('Название')
                        ->required()
                        ->maxLength(160)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                    TextInput::make('slug')
                        ->label('URL')
                        ->readOnly()
                        ->dehydrated()
                        ->maxLength(180)
                        ->helperText('Сформируется из названия при сохранении.'),
                    TextInput::make('sku')->label('Артикул')->required()->unique(ignoreRecord: true)->maxLength(80),
                    Select::make('category_id')->label('Категория')->relationship('category', 'name')->required()->searchable()->preload(),
                    Textarea::make('description')->label('Описание')->required()->rows(4)->columnSpanFull(),
                ]),
                Section::make('Цена и наличие')->columns(2)->schema([
                    TextInput::make('price_minor')
                        ->label('Цена')
                        ->prefix('₽')
                        ->type('text')
                        ->numeric()
                        ->minValue(0.01)
                        ->required()
                        ->mutateStateForValidationUsing(fn ($state) => filled($state)
                            ? str_replace(',', '.', trim((string) $state))
                            : $state)
                        ->afterStateHydrated(fn (TextInput $component, $state) => $component->state(
                            $state === null ? null : number_format($state / 100, 2, '.', ''),
                        ))
                        ->dehydrateStateUsing(fn ($state): ?int => filled($state)
                            ? (int) round((float) str_replace(',', '.', (string) $state) * 100)
                            : null),
                    TextInput::make('old_price_minor')
                        ->label('Старая цена')
                        ->prefix('₽')
                        ->type('text')
                        ->numeric()
                        ->minValue(0.01)
                        ->rules(['gt:price_minor'])
                        ->mutateStateForValidationUsing(fn ($state) => filled($state)
                            ? str_replace(',', '.', trim((string) $state))
                            : $state)
                        ->afterStateHydrated(fn (TextInput $component, $state) => $component->state(
                            $state === null ? null : number_format($state / 100, 2, '.', ''),
                        ))
                        ->dehydrateStateUsing(fn ($state): ?int => filled($state)
                            ? (int) round((float) str_replace(',', '.', (string) $state) * 100)
                            : null),
                    Select::make('unit')
                        ->label('Единица измерения')
                        ->options(fn (): array => CatalogUnitModel::query()
                            ->orderBy('position')
                            ->orderBy('name')
                            ->pluck('name', 'name')
                            ->all())
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('stock')->label('Остаток')->numeric()->integer()->minValue(0)->required(),
                    ViewField::make('image')
                        ->label('Изображение товара')
                        ->view('filament.forms.components.product-image-gallery')
                        ->viewData([
                            'images' => collect(glob(public_path('images/products/*.jpg')) ?: [])
                                ->map(fn (string $path): array => [
                                    'path' => '/images/products/'.basename($path),
                                    'name' => basename($path),
                                ])
                                ->all(),
                        ])
                        ->columnSpanFull(),
                    Toggle::make('published')->label('Опубликован')->default(false),
                    Toggle::make('featured')->label('Рекомендуемый'),
                ]),
            ]);
    }
}
