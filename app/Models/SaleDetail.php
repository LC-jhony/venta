<?php

namespace App\Models;

use App\Models\Sale;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SaleDetail extends Model
{
    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price_unit',
        'total_price',
        'discount',
    ];
    public function product(): BelongsTo
    {
        return $this->belongsTo(
            related: Product::class,
            foreignKey: 'product_id',
        );
    }
    public function sale(): BelongsTo
    {
        return $this->belongsTo(
            related: Sale::class,
            foreignKey: 'sale_id',
        );
    }
}
