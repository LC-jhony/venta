<?php

namespace App\Filament\Clusters\Product;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

class ProductCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Squares2x2;
    protected static ?string $title = "Productos";
    protected static ?string $clusterBreadcrumb = 'Cluster';
}
