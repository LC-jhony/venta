<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Models\Sale;
use App\Trait\SaleProductAddTrait;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Repeater\TableColumn;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Alignment;

class SaleForm
{
    use SaleProductAddTrait;

    public static function configure(Schema $schema): Schema
    {
        $instance = new static;

        return $schema
            ->components([
                Section::make('Informacion de Venta')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('barcode')
                            ->label('Código de barras')
                            ->suffixIcon('heroicon-o-qr-code')
                            ->placeholder('Escanee o ingrese código de barras...')
                            ->autocomplete(false)
                            ->reactive()
                            ->afterStateUpdated(function ($state, $get, $set) use ($instance) {
                                if (! empty($state)) {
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
                            ->default('FAC-'.now()->format('Y').'-'.rand(1000, 999999))
                            ->required()
                            ->unique(Sale::class, 'invoice_number', ignoreRecord: true)
                            ->disabled()
                            ->dehydrated(),
                        Textarea::make('notes')
                            ->label('Notas')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
                Group::make()
                    ->schema([
                        Grid::make()
                            ->columnSpanFull()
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
                                            ->default(1)
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function ($state, $get, $set) {
                                                if ($state) {
                                                    $product = \App\Models\Product::find($state);
                                                    if ($product) {
                                                        $set('price_unit', $product->sale_price);
                                                        // calcular total del item
                                                        $quantity = (float) $get('quantity') ?? 1;
                                                        $priceUnit = (float) $product->sale_price;
                                                        $discount = (float) ($get('discount') ?? 0);
                                                        $totalPrice = ($quantity * $priceUnit) - $discount;
                                                        $set('total_price', round($totalPrice, 2));
                                                        // Recalcular totales generales inmediatamente
                                                        $instance->recalculateTotalsFromLivewire($livewire);
                                                    }
                                                }
                                            }),
                                        TextInput::make('quantity')
                                            ->label('Cantidad')
                                            ->required()
                                            ->numeric()
                                            ->default(1)
                                            ->minValue(1)
                                            ->live()
                                            ->afterStateUpdated(function ($state, $get, $set, $livewire) use ($instance) {
                                                // Calcular total del item
                                                $quantity = (float) ($state ?? 1);
                                                $priceUnit = (float) ($get('price_unit') ?? 0);
                                                $discount = (float) ($get('discount') ?? 0);
                                                $totalPrice = ($quantity * $priceUnit) - $discount;
                                                $set('total_price', round($totalPrice, 2));

                                                // Recalcular totales generales inmediatamente
                                                $instance->recalculateTotalsFromLivewire($livewire);
                                            }),

                                        TextInput::make('price_unit')
                                            ->label('Precio unitario')
                                            ->required()->numeric()
                                            ->prefix('S/.')
                                            ->live() // Cambiar a live sin onBlur para tiempo real
                                            ->afterStateUpdated(function ($state, $get, $set, $livewire) use ($instance) {
                                                // Calcular total del item
                                                $quantity = (float) ($get('quantity') ?? 1);
                                                $priceUnit = (float) ($state ?? 0);
                                                $discount = (float) ($get('discount') ?? 0);
                                                $totalPrice = ($quantity * $priceUnit) - $discount;
                                                $set('total_price', round($totalPrice, 2));

                                                // Recalcular totales generales inmediatamente
                                                $instance->recalculateTotalsFromLivewire($livewire);
                                            }),

                                        TextInput::make('discount')
                                            ->label('Descuento')
                                            ->numeric()
                                            ->default(0)
                                            ->prefix('S/.')
                                            ->live()
                                            ->afterStateUpdated(function ($state, $get, $set, $livewire) use ($instance) {
                                                // Calcular total del item
                                                $quantity = (float) ($get('quantity') ?? 1);
                                                $priceUnit = (float) ($get('price_unit') ?? 0);
                                                $discount = (float) ($state ?? 0);
                                                $totalPrice = ($quantity * $priceUnit) - $discount;
                                                $set('total_price', round($totalPrice, 2));

                                                // Recalcular totales generales inmediatamente
                                                $instance->recalculateTotalsFromLivewire($livewire);
                                            }),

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
                                    ->afterStateUpdated(function ($state, $get, $set, $livewire) use ($instance) {
                                        // Recalcular totales cuando cambia el estado del repeater
                                        $instance->recalculateTotalsFromLivewire($livewire);
                                    })
                                    ->deleteAction(
                                        fn ($action) => $action->after(function ($get, $set, $livewire) use ($instance) {
                                            // Recalcular totales al eliminar un item
                                            $instance->recalculateTotalsFromLivewire($livewire);
                                        })
                                    )
                                    ->addAction(
                                        fn ($action) => $action->after(function ($get, $set, $livewire) use ($instance) {
                                            // Recalcular totales al agregar un item
                                            $instance->recalculateTotalsFromLivewire($livewire);
                                        })
                                    ),
                            ])
                            ->columns(4),
                    ])
                    ->columnSpan(['lg' => 4]),

                Group::make()
                    ->schema([
                        Section::make('Totales')
                            ->schema([
                                TextInput::make('subtotal')
                                    ->required()
                                    ->numeric()
                                    ->prefix('S/.')
                                    ->readOnly(),
                                TextInput::make('tax')
                                    ->required()
                                    ->numeric()
                                    ->prefix('IGV (%)')
                                    ->readOnly(),
                                TextInput::make('total')
                                    ->required()
                                    ->numeric()
                                    ->prefix('S/.')
                                    ->readOnly(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(5);
    }
}
