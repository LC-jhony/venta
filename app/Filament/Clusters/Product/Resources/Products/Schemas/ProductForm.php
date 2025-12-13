<?php

namespace App\Filament\Clusters\Product\Resources\Products\Schemas;

use App\Models\Category;
use App\Models\PriceRule;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->options(Category::where('status', true)->pluck('name', 'id')->toArray())
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                TextInput::make('name')
                    ->required(),
                TextInput::make('sku')
                    ->label('SKU')
                    ->default(null),
                TextInput::make('barcode')
                    ->default(null),
                TextInput::make('cost_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                Select::make('profit_percentage_id')
                    ->options(PriceRule::all()->pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required()
                    ->native(false),
                TextInput::make('sale_price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('min_stock')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('max_stock')
                    ->numeric()
                    ->default(null),
                TextInput::make('unit')
                    ->required()
                    ->default('unidad'),
                TextInput::make('brand')
                    ->default(null),
                FileUpload::make('image')
                    ->image(),
                Toggle::make('status')
                    ->required(),
                Toggle::make('featured')
                    ->required(),
            ]);
    }
}
