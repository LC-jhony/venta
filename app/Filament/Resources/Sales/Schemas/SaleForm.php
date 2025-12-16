<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Sale;
use App\Models\Product;
use Filament\Schemas\Schema;
use App\Trait\AddProductTrait;
use App\Trait\SaleProductAddTrait;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Support\Enums\Alignment;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Repeater\TableColumn;


class SaleForm
{
    use SaleProductAddTrait;
    public static function configure(Schema $schema): Schema
    {
        $instance = new static();
        return $schema
            ->components([
                Group::make()
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Informacion de Venta')
                            ->columns(3)
                            ->schema([
                                TextInput::make('barcode')
                                    ->label('Código de barras')
                                    ->suffixIcon('heroicon-o-qr-code')
                                    ->placeholder('Escanee o ingrese código de barras...')
                                    ->autocomplete(false)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, $get, $set) use ($instance) {
                                        if (!empty($state)) {
                                            $instance->addProduct($state, $get, $set);
                                        }
                                    })
                                    ->dehydrated(false),
                                Select::make('user_id')
                                    ->label('Usuario/Vendedor')
                                    ->relationship('user', 'name')
                                    ->required()
                                    ->searchable()
                                    ->preload()
                                    ->default(auth()->id()),
                                TextInput::make('invoice_number')
                                    ->label('Número de Factura')
                                    ->default('FAC-' . now()->format('Y') . '-' . rand(1000, 999999))
                                    ->required()
                                    ->unique(Sale::class, 'invoice_number', ignoreRecord: true)
                                    ->disabled()
                                    ->dehydrated(),
                                Textarea::make('notes')
                                    ->label('Notas')
                                    ->columnSpanFull(),
                            ])
                    ]),

                //////
                Group::make()
                    ->columns(12)
                    ->columnSpanFull()
                    ->schema([
                        Grid::make()
                            ->schema([
                                Repeater::make('saleDetail')
                                    ->reactive()
                                    ->relationship('saleDetail')
                                    ->label('Productos')
                                    ->table([
                                        TableColumn::make('Producto')
                                            ->width('350px')
                                            ->alignment(Alignment::Left),
                                        TableColumn::make('Cantidad')
                                            ->width('100px')
                                            ->alignment(Alignment::Center),
                                        TableColumn::make('Precio Unit.')
                                            ->width('120px')
                                            ->alignment(Alignment::End),
                                        TableColumn::make('Total')
                                            ->width('120px')
                                            ->alignment(Alignment::End),
                                    ])
                                    ->schema([
                                        Select::make('product_id')
                                            ->label('Producto')
                                            ->relationship('product', 'name')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function ($state, $get, $set) use ($instance) {
                                                if ($state) {
                                                    $product = \App\Models\Product::find($state);
                                                    if ($product) {
                                                        $set('price_unit', $product->sale_price);
                                                        $quantity = $get('quantity') ?: 1;
                                                        $set('quantity', $quantity);
                                                        $instance->updateItemTotal($state, $get, $set);
                                                    }
                                                }
                                            }),
                                        TextInput::make('quantity')
                                            ->label('Cantidad')
                                            ->required()
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(1)
                                            ->live(),

                                        TextInput::make('price_unit')
                                            ->label('Precio unitario')
                                            ->required()
                                            ->numeric()
                                            ->prefix('S/.')
                                            ->live(),

                                        TextInput::make('discount')
                                            ->label('Descuento')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('S/.')
                                            ->live(),

                                        TextInput::make('total_price')
                                            ->label('Total')
                                            ->required()
                                            ->numeric()
                                            ->prefix('S/.')
                                            ->disabled()
                                            ->dehydrated(),
                                    ])
                                    ->columnSpanFull()
                                    ->defaultItems(0)
                                    ->addActionLabel('Agregar producto')
                                    ->reorderable(false)
                                    ->collapsible()
                                    ->live()
                            ])->columnSpan(10),

                        Grid::make()
                            ->schema([
                                Section::make('Totales')
                                    ->schema([
                                        TextInput::make('subtotal')
                                            ->required()
                                            ->numeric()
                                            ->readOnly(),
                                        TextInput::make('tax')
                                            ->required()
                                            ->numeric()
                                            ->readOnly(),
                                        TextInput::make('total')
                                            ->required()
                                            ->numeric()
                                            ->readOnly(),
                                    ]),

                            ])->columnSpan(2),
                    ]),
            ]);
    }
}
