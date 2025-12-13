<?php

namespace App\Filament\Clusters\Product\Resources\Products;

use BackedEnum;
use App\Models\Product;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use App\Filament\Clusters\Product\ProductCluster;
use App\Filament\Clusters\Product\Resources\Products\Pages\EditProduct;
use App\Filament\Clusters\Product\Resources\Products\Pages\ViewProduct;
use App\Filament\Clusters\Product\Resources\Products\Pages\ListProducts;
use App\Filament\Clusters\Product\Resources\Products\Pages\CreateProduct;
use App\Filament\Clusters\Product\Resources\Products\Schemas\ProductForm;
use App\Filament\Clusters\Product\Resources\Products\Tables\ProductsTable;
use App\Filament\Clusters\Product\Resources\Products\Schemas\ProductInfolist;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::Bolt;

    protected static ?string $cluster = ProductCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Producto';

    protected static ?int $clusternavigationSort = 0;

    public static function form(Schema $schema): Schema
    {
        return ProductForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProductInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            // 'create' => CreateProduct::route('/create'),
            'view' => ViewProduct::route('/{record}'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }
}
