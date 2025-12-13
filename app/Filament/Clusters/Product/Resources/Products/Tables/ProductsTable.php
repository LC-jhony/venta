<?php

namespace App\Filament\Clusters\Product\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('foto')
                    ->circular(),
                TextColumn::make('category.name')
                    ->label('Categoria')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable(),
                TextColumn::make('barcode')
                    ->label('Codigo')
                    ->searchable(),
                TextColumn::make('cost_price')
                    ->label('P. C')
                    ->money()
                    ->sortable(),
                TextColumn::make('profit_percentage_id')
                    ->label('P. P')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('sale_price')
                    ->label('P. V')
                    ->money()
                    ->sortable(),
                TextColumn::make('stock')
                    ->label('Stock')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('min_stock')
                    ->label('Minimo S.')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('max_stock')
                    ->label('Maximo S.')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('unit')
                    ->label('U. M')
                    ->searchable(),
                TextColumn::make('brand')
                    ->label('Marca')
                    ->searchable(),

                IconColumn::make('status')
                    ->label('Estado')
                    ->boolean(),
                IconColumn::make('featured')
                    ->label('Presentacion')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
