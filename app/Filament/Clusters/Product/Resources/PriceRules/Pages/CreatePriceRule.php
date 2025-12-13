<?php

namespace App\Filament\Clusters\Product\Resources\PriceRules\Pages;

use App\Filament\Clusters\Product\Resources\PriceRules\PriceRuleResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePriceRule extends CreateRecord
{
    protected static string $resource = PriceRuleResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
