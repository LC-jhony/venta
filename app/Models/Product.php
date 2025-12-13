<?php

namespace App\Models;

use App\Models\PriceRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'barcode',
        'cost_price',
        'profit_percentage_id',
        'sale_price',
        'stock',
        'min_stock',
        'max_stock',
        'unit',
        'brand',
        'image',

    ];
    public function category(): BelongsTo
    {
        return $this->belongsTo(
            related: Category::class,
            foreignKey: 'category_id'
        );
    }
    // protected static function booted()
    // {
    //     static::saving(function ($product) {
    //         $product->sale_price = $product->calculateSalePrice();
    //     });
    // }
    // /**
    //  * Calcula el precio de venta del producto.
    //  * Calcula el precio de venta basado en las reglas 
    //  */
    // public function calculateSalePrice(): float
    // {
    //     $rule = PriceRule::find($this->profit_percentage_id);
    //     if (!$rule || !$rule->status) {
    //         $rule = PriceRule::where('is_default', true)->where('status', true)->first();
    //     }
    //     if (!$rule) {
    //         throw new \Exception('No existe una Regla de precios válida');
    //     }
    //     return round(
    //         $this->cost_price + ($this->cost_price * $rule->profit_margin / 100),
    //         2
    //     );
    // }
    public function priceRule()
    {
        return $this->belongsTo(PriceRule::class, 'profit_percentage_id');
    }
}
