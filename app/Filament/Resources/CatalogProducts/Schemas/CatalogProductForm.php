<?php

namespace App\Filament\Resources\CatalogProducts\Schemas;

use App\Modules\Catalog\Application\Services\ProductSeoMetadata;
use App\Modules\Catalog\Infrastructure\Persistence\Eloquent\ProductModel;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CatalogProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Grid::make(['default' => 1, 'xl' => 4])
                    ->schema([
                        Tabs::make('Разделы товара')
                            ->tabs([
                                Tab::make('Основное')->schema([
                                    Section::make('Карточка товара')->columns(2)->schema([
                                        TextInput::make('name')
                                            ->label('Название')
                                            ->required()
                                            ->maxLength(160)
                                            ->live(debounce: 650)
                                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                                        TextInput::make('sku')->label('Артикул')->required()->unique(ignoreRecord: true)->maxLength(80)->live(debounce: 350),
                                        Textarea::make('description')
                                            ->label('Описание')
                                            ->required()
                                            ->rows(4)
                                            ->live(debounce: 650)
                                            ->columnSpanFull(),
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
                                                : null)
                                            ->live(debounce: 350),
                                        TextInput::make('old_price_minor')
                                            ->label('Старая цена')
                                            ->prefix('₽')
                                            ->type('text')
                                            ->numeric()
                                            ->minValue(0.01)
                                            ->rules(fn (Get $get): array => [
                                                function (string $attribute, mixed $value, Closure $fail) use ($get): void {
                                                    $currentPrice = $get('price_minor');

                                                    if (filled($value) && filled($currentPrice) && (float) str_replace(',', '.', (string) $value) <= (float) str_replace(',', '.', (string) $currentPrice)) {
                                                        $fail('Старая цена должна быть выше текущей цены.');
                                                    }
                                                },
                                            ])
                                            ->mutateStateForValidationUsing(fn ($state) => filled($state)
                                                ? str_replace(',', '.', trim((string) $state))
                                                : $state)
                                            ->afterStateHydrated(fn (TextInput $component, $state) => $component->state(
                                                $state === null ? null : number_format($state / 100, 2, '.', ''),
                                            ))
                                            ->dehydrateStateUsing(fn ($state): ?int => filled($state)
                                                ? (int) round((float) str_replace(',', '.', (string) $state) * 100)
                                                : null)
                                            ->live(debounce: 350),
                                        TextInput::make('stock')->label('Остаток')->numeric()->integer()->minValue(0)->required()->live(debounce: 350),
                                        Toggle::make('featured')->label('Рекомендуемый')->live(),
                                    ]),
                                ]),
                                Tab::make('Характеристики')->schema([
                                    Section::make('Характеристики товара')->schema([
                                        Repeater::make('characteristicValues')
                                            ->hiddenLabel()
                                            ->relationship()
                                            ->live()
                                            ->defaultItems(0)
                                            ->addActionLabel('Добавить характеристику')
                                            ->extraAttributes(['class' => 'catalog-product-characteristics'])
                                            ->table([
                                                TableColumn::make('Характеристика')->markAsRequired(),
                                                TableColumn::make('Значение')->markAsRequired(),
                                            ])
                                            ->schema([
                                                Select::make('characteristic_id')
                                                    ->label('Характеристика')
                                                    ->hiddenLabel()
                                                    ->relationship('characteristic', 'name')
                                                    ->searchable()
                                                    ->preload()
                                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                                    ->required(),
                                                TextInput::make('value')->label('Значение')->hiddenLabel()->required()->maxLength(255),
                                            ]),
                                    ]),
                                ]),
                                Tab::make('Изображения')->schema([
                                    Section::make('Изображение товара')->schema([
                                        Hidden::make('image'),
                                        ViewField::make('images')
                                            ->hiddenLabel()
                                            ->default(fn (Get $get): array => filled($get('image')) ? [$get('image')] : [])
                                            ->view('filament.forms.components.product-image-gallery')
                                            ->viewData(fn (Get $get, ViewField $component): array => [
                                                'images' => collect(glob(public_path('images/products/*.jpg')) ?: [])
                                                    ->map(fn (string $path): array => [
                                                        'path' => '/images/products/'.basename($path),
                                                        'name' => basename($path),
                                                    ])
                                                    ->all(),
                                                'mainImage' => $get('image'),
                                                'mainImageStatePath' => Str::beforeLast($component->getStatePath(), '.').'.image',
                                            ])
                                            ->live(),
                                    ]),
                                ]),
                                Tab::make('SEO')->schema([
                                    Section::make('SEO URL')->schema([
                                        TextInput::make('slug')
                                            ->label('Слаг')
                                            ->required()
                                            ->unique(ignoreRecord: true)
                                            ->maxLength(180)
                                            ->live(debounce: 650)
                                            ->helperText('Адрес товара в каталоге.'),
                                    ]),
                                    Section::make('Поисковые метаданные')->columns(2)->schema([
                                        TextInput::make('meta_title')
                                            ->label('Meta Title')
                                            ->maxLength(255)
                                            ->live(debounce: 650)
                                            ->columnSpanFull(),
                                        Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->live(debounce: 650)
                                            ->columnSpanFull(),
                                        ViewField::make('seo_preview')
                                            ->label('Предпросмотр поисковой выдачи')
                                            ->view('filament.forms.components.product-seo-preview')
                                            ->viewData(fn (Get $get): array => [
                                                'productName' => (string) ($get('name') ?? ''),
                                                'productDescription' => (string) ($get('description') ?? ''),
                                                'metaTitle' => (string) ($get('meta_title') ?? ''),
                                                'metaDescription' => (string) ($get('meta_description') ?? ''),
                                                'slug' => Str::slug((string) ($get('slug') ?: $get('name') ?: 'товар')),
                                                'metadata' => ProductSeoMetadata::make(
                                                    $get('name'),
                                                    $get('description'),
                                                    $get('meta_title'),
                                                    $get('meta_description'),
                                                ),
                                                'resultUrl' => route('catalog.show', ['slug' => Str::slug((string) ($get('slug') ?: $get('name') ?: 'товар'))]),
                                                'siteName' => 'Мастерюга',
                                                'faviconUrl' => asset('favicon.svg'),
                                            ])
                                            ->dehydrated(false)
                                            ->columnSpanFull(),
                                    ]),
                                ]),
                                Tab::make('Предпросмотр')->schema([
                                    Section::make('Страница товара')->schema([
                                        ViewField::make('public_preview')
                                            ->label('Предпросмотр витрины')
                                            ->view('filament.forms.components.product-page-preview')
                                            ->viewData(fn (ViewField $component): array => [
                                                'previewUrl' => ($record = $component->getRecord()) instanceof ProductModel
                                                    ? route('catalog.preview', ['productId' => $record->getKey()])
                                                    : null,
                                            ])
                                            ->dehydrated(false),
                                    ]),
                                ]),
                            ])
                            ->persistTabInQueryString('product-tab')
                            ->columnSpan(['xl' => 3]),
                        Grid::make(1)
                            ->schema([
                                Section::make()
                                    ->schema([
                                        Toggle::make('published')->label('Опубликован')->default(false)->live(),
                                        Actions::make([
                                            Action::make('openProduct')
                                                ->label('Перейти к товару')
                                                ->icon('heroicon-m-arrow-top-right-on-square')
                                                ->color('gray')
                                                ->url(fn (Get $get): ?string => filled($get('slug'))
                                                    ? route('catalog.show', ['slug' => $get('slug')])
                                                    : null, true)
                                                ->visible(fn (Get $get): bool => (bool) $get('published') && filled($get('slug'))),
                                        ]),
                                    ]),
                                Section::make('Каталог')
                                    ->schema([
                                        Select::make('category_id')->label('Категория')->relationship('category', 'name')->required()->searchable()->preload()->live(),
                                        Select::make('brand_id')->label('Производитель')->relationship('brand', 'name')->searchable()->preload()->live(),
                                    ]),
                            ])
                            ->columnSpan(['xl' => 1]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
