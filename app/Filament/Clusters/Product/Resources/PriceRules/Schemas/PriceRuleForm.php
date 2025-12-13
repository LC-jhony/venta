<?php

namespace App\Filament\Clusters\Product\Resources\PriceRules\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PriceRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('profit_margin')
                    ->required()
                    ->numeric(),
                TextInput::make('min_cost')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                TextInput::make('max_cost')
                    ->numeric()
                    ->default(null)
                    ->prefix('$'),
                Toggle::make('is_default')
                    ->required(),
                Toggle::make('status')
                    ->required(),
            ]);
    }
}
