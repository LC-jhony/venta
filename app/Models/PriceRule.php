<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PriceRule extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'profit_margin',
        'min_cost',
        'max_cost',
        'is_default',
        'status',
    ];
    protected $casts = [
        'profit_margin' => 'decimal:2',
        'min_cost'      => 'decimal:2',
        'max_cost'      => 'decimal:2',
        'is_default'    => 'boolean',
        'status'        => 'boolean',
    ];
    public function productos(): HasMany
    {
        return $this->hasMany(Product::class, 'regla_precio_id');
    }
    /**
     * Resuelve la regla de precio para un costo determinado.
     * obtine la regla correcta según el costo del producto
     */
    public static function resolveForCost(float $cost): ?self
    {
        return self::where('status', true)
            ->where(function ($query) use ($cost) {
                $query
                    ->where(function ($q) use ($cost) {
                        $q->whereNotNull('min_cost')
                            ->whereNotNull('max_cost')
                            ->where('min_cost', '<=', $cost)
                            ->where('max_cost', '>=', $cost);
                    })
                    ->orWhere('is_default', true);
            })
            ->orderByDesc('is_default')
            ->first();
    }
}
