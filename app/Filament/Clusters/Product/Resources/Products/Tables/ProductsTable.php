<?php

namespace App\Filament\Clusters\Product\Resources\Products\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Grouping\Group;
use Tapp\FilamentProgressBarColumn\Tables\Columns\ProgressBarColumn;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->striped()
            ->groups([
                Group::make('category.name')
                    ->titlePrefixedWithLabel(false),
            ])
            ->groupingSettingsHidden()
            ->columns([
                ImageColumn::make('image')
                    ->label('foto')
                    ->circular(),
                // TextColumn::make('category.name')
                //     ->label('Categoria')
                //     ->numeric()
                //     ->sortable(),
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
                TextColumn::make('priceRule.name')
                    ->label('P. R')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('sale_price')
                    ->label('P. V')
                    ->money()
                    ->sortable(),
                ProgressBarColumn::make('stock')
                    ->maxValue(100)
                    // ->maxValue(fn($record) => $record->max_capacity)
                    ->lowThreshold(50)
                    ->dangerColor('#dc2626')
                    ->warningColor('#f97316')
                    ->successColor('#16a34a')
                    ->dangerLabel(fn($state) => 'Out of stock')
                    ->warningLabel(fn($state) => "{$state} low stock"),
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
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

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
