<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
    // public function productos(): HasMany
    // {
    //     return $this->hasMany(::class, 'regla_precio_id');
    // }
}
