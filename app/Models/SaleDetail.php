<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'sale_id',
        'product_id',
        'quantity',
        'price_bs',
        'price_usd',
        'purchase_price_bs',
        'purchase_price_usd',
        'iva_percentage',
        'iva_bs',
        'iva_usd',
        'subtotal_bs',
        'subtotal_usd',
        'profit_bs',
        'profit_usd',
    ];

    protected $casts = [
        'price_bs' => 'decimal:2',
        'price_usd' => 'decimal:2',
        'purchase_price_bs' => 'decimal:2',
        'purchase_price_usd' => 'decimal:2',
        'iva_percentage' => 'decimal:2',
        'iva_bs' => 'decimal:2',
        'iva_usd' => 'decimal:2',
        'subtotal_bs' => 'decimal:2',
        'subtotal_usd' => 'decimal:2',
        'profit_bs' => 'decimal:2',
        'profit_usd' => 'decimal:2',
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accesor para el margen de ganancia por unidad
    public function getUnitProfitBsAttribute()
    {
        return $this->price_bs - $this->purchase_price_bs;
    }

    public function getUnitProfitUsdAttribute()
    {
        return $this->price_usd - $this->purchase_price_usd;
    }
}