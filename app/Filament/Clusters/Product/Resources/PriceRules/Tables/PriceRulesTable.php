<?php

namespace App\Filament\Clusters\Product\Resources\PriceRules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PriceRulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),
                TextColumn::make('profit_margin')
                    ->label('Margen')
                    ->numeric()
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('min_cost')
                    ->label('Minimo')
                    ->money()
                    ->sortable()
                    ->alignCenter()
                    ->placeholder('-'),
                TextColumn::make('max_cost')
                    ->label('Maximo')
                    ->money()
                    ->sortable()
                    ->alignCenter()
                    ->placeholder('-'),
                IconColumn::make('is_default')
                    ->label('Predeterminado')
                    ->boolean(),
                IconColumn::make('status')
                    ->label('Estado')
                    ->boolean(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_default')
                    ->options([
                        '1' => 'Activo',
                        '0' => 'Inactivo',
                    ])
                    ->native(false),
                SelectFilter::make('status')
                    ->options([
                        '1' => 'Activo',
                        '0' => 'Inactivo',
                    ])
                    ->native(false),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
