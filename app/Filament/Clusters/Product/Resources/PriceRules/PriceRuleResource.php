<?php

namespace App\Filament\Clusters\Product\Resources\PriceRules;

use App\Filament\Clusters\Product\ProductCluster;
use App\Filament\Clusters\Product\Resources\PriceRules\Pages\CreatePriceRule;
use App\Filament\Clusters\Product\Resources\PriceRules\Pages\EditPriceRule;
use App\Filament\Clusters\Product\Resources\PriceRules\Pages\ListPriceRules;
use App\Filament\Clusters\Product\Resources\PriceRules\Schemas\PriceRuleForm;
use App\Filament\Clusters\Product\Resources\PriceRules\Tables\PriceRulesTable;
use Filament\Pages\Enums\SubNavigationPosition;
use App\Models\PriceRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PriceRuleResource extends Resource
{
    protected static ?string $model = PriceRule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::CurrencyDollar;

    protected static ?string $cluster = ProductCluster::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Regla de Precio';
    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return PriceRuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PriceRulesTable::configure($table);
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
            'index' => ListPriceRules::route('/'),
            //  'create' => CreatePriceRule::route('/create'),
            'edit' => EditPriceRule::route('/{record}/edit'),
        ];
    }
}
