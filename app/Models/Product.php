<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'category_id',
        'purchase_price_bs',
        'purchase_price_usd',
        'price_bs',
        'price_usd',
        'profit_margin_bs',
        'profit_margin_usd',
        'profit_percentage',
        'stock',
        'min_stock',
        'iva_percentage',
        'image',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'purchase_price_bs' => 'decimal:2',
        'purchase_price_usd' => 'decimal:2',
        'price_bs' => 'decimal:2',
        'price_usd' => 'decimal:2',
        'profit_margin_bs' => 'decimal:2',
        'profit_margin_usd' => 'decimal:2',
        'profit_percentage' => 'decimal:2',
        'iva_percentage' => 'decimal:2',
         'stock' => 'integer',      // ← Agregar
    'min_stock' => 'integer',  // ← Agregar
       
    ];

    // Boot method para calcular automáticamente las ganancias
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            // Calcular margen de ganancia en Bs
            if ($product->price_bs && $product->purchase_price_bs) {
                $product->profit_margin_bs = $product->price_bs - $product->purchase_price_bs;
                $product->profit_percentage = $product->purchase_price_bs > 0 
                    ? (($product->price_bs - $product->purchase_price_bs) / $product->purchase_price_bs) * 100 
                    : 0;
            }

            // Calcular margen de ganancia en USD
            if ($product->price_usd && $product->purchase_price_usd) {
                $product->profit_margin_usd = $product->price_usd - $product->purchase_price_usd;
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock', '<=', 'min_stock');
    }

    // Accesor para formatear el margen de ganancia
    public function getProfitMarginFormattedAttribute()
    {
        $margin = $this->profit_margin_bs;
        
        if ($margin > 0) {
            return "+Bs. " . number_format($margin, 2);
        } elseif ($margin < 0) {
            return "-Bs. " . number_format(abs($margin), 2);
        }
        return "Bs. 0.00";
    }

    // Accesor para el color según ganancia/pérdida
    public function getProfitColorAttribute()
    {
        if ($this->profit_margin_bs > 0) {
            return 'text-green-600';
        } elseif ($this->profit_margin_bs < 0) {
            return 'text-red-600';
        }
        return 'text-gray-600';
    }

    // Calcular ganancia potencial total del inventario
    public function getTotalPotentialProfitBsAttribute()
    {
        return $this->profit_margin_bs * $this->stock;
    }

    public function getTotalPotentialProfitUsdAttribute()
    {
        return $this->profit_margin_usd * $this->stock;
    }
    // En app/Models/Product.php, agregar:

// Relación con movimientos de inventario
public function inventoryMovements()
{
    return $this->hasMany(InventoryMovement::class);
}

// Método para obtener total vendido
public function getTotalSoldAttribute()
{
    return $this->inventoryMovements()
        ->where('type', 'salida')
        ->sum('quantity');
}

// Método para obtener total de entradas
public function getTotalInputAttribute()
{
    return $this->inventoryMovements()
        ->where('type', 'entrada')
        ->sum('quantity');
}

// Método para obtener última entrada
public function getLastInputAttribute()
{
    return $this->inventoryMovements()
        ->where('type', 'entrada')
        ->latest()
        ->first();
}

// Método para obtener última salida
public function getLastOutputAttribute()
{
    return $this->inventoryMovements()
        ->where('type', 'salida')
        ->latest()
        ->first();
}
}