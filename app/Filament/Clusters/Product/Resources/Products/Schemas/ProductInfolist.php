<?php

namespace App\Filament\Clusters\Product\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('category_id')
                    ->numeric(),
                TextEntry::make('name'),
                TextEntry::make('sku')
                    ->label('SKU')
                    ->placeholder('-'),
                ViewEntry::make('barcode')
                    ->placeholder('-')
                    ->view('filament.infolists.components.bar-code'),
                TextEntry::make('cost_price')
                    ->money(),
                TextEntry::make('profit_percentage_id')
                    ->numeric(),
                TextEntry::make('sale_price')
                    ->money(),
                TextEntry::make('stock')
                    ->numeric(),
                TextEntry::make('min_stock')
                    ->numeric(),
                TextEntry::make('max_stock')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('unit'),
                TextEntry::make('brand')
                    ->placeholder('-'),
                ImageEntry::make('image')
                    ->placeholder('-'),
                IconEntry::make('status')
                    ->boolean(),
                IconEntry::make('featured')
                    ->boolean(),
                //     TextEntry::make('created_at')
                //         ->dateTime()
                //         ->placeholder('-'),
                //     TextEntry::make('updated_at')
                //         ->dateTime()
                //         ->placeholder('-'),
                //     TextEntry::make('deleted_at')
                //         ->dateTime()
                //         ->visible(fn (Product $record): bool => $record->trashed()),
            ]);
    }
}
