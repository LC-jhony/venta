<?php

namespace App\Filament\Clusters\Product\Resources\Products\Schemas;

use App\Models\Category;
use App\Models\PriceRule;
use Illuminate\Support\Str;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;


class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make()
                            ->schema([
                                Select::make('category_id')
                                    ->label('Categoria')
                                    ->options(Category::where('status', true)->pluck('name', 'id')->toArray())
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->native(false)
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->reactive()
                                            ->required()
                                            ->afterStateUpdated(fn(string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                                        TextInput::make('slug')
                                            ->disabled()
                                            ->dehydrated()
                                            ->required()
                                            ->unique(Category::class, 'slug', ignoreRecord: true),
                                    ]),
                                TextInput::make('name')
                                    ->label('Nombre')
                                    ->required(),
                                TextInput::make('sku')
                                    ->label('SKU')
                                    ->unique(ignoreRecord: true)
                                    ->default(null),
                                TextInput::make('barcode')
                                    ->label('Código de barras')
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(100),
                                TextInput::make('brand')
                                    ->label('Marca')
                                    ->default(null),
                                TextInput::make('unit')
                                    ->label('Unidad')
                                    ->required()
                                    ->default('unidad'),
                            ])
                            ->columns(2),

                        Section::make('Images')
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->directory('products')
                                    ->maxSize(2048)
                                    ->imageEditor()
                                    ->columnSpanFull(),
                            ])
                            ->collapsible(),
                        Section::make('Pricing')
                            ->schema([
                                TextInput::make('cost_price')
                                    ->label('Precio de costo')
                                    ->required()
                                    ->numeric()
                                    ->prefix('$')
                                    ->reactive()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateSalePrice($get, $set);
                                    }),
                                Select::make('profit_percentage_id')
                                    ->label('Regla de ganancia')
                                    ->options(PriceRule::where('status', true)
                                        ->pluck('name', 'id')->toArray())
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->reactive()
                                    ->native(false)
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        self::updateSalePrice($get, $set);
                                    }),
                                TextInput::make('sale_price')
                                    ->label('Precio de venta')
                                    ->disabled()
                                    ->nullable()
                                    ->numeric()
                                    ->prefix('$')
                                    ->dehydrated(),
                            ])
                            ->columns(2),

                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Inventory')
                            ->schema([
                                TextInput::make('stock')
                                    ->label('Stock')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                TextInput::make('min_stock')
                                    ->label('Stock minimo')
                                    ->required()
                                    ->numeric()
                                    ->default(0),
                                TextInput::make('max_stock')
                                    ->label('Stock Maximo')
                                    ->numeric()
                                    ->default(null),
                            ])
                            ->columns(1),


                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }
    protected static function updateSalePrice(Get $get, Set $set): void
    {
        $cost = $get('cost_price');
        $ruleId = $get('profit_percentage_id');

        if (!$cost || !$ruleId) {
            $set('sale_price', null);
            return;
        }

        $rule = PriceRule::find($ruleId);

        if (!$rule) {
            $set('sale_price', null);
            return;
        }

        $salePrice = $cost + ($cost * $rule->profit_margin / 100);

        $set('sale_price', round($salePrice, 2));
    }
}
