<?php

namespace App\Filament\Clusters\Product\Resources\PriceRules\Pages;

use App\Filament\Clusters\Product\Resources\PriceRules\PriceRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;


class ListPriceRules extends ListRecords
{
    protected static string $resource = PriceRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-o-squares-plus')
                ->slideOver(),
        ];
    }
}
