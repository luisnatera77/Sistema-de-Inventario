<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'user_id',
        'sale_id',
        'type',
        'quantity',
        'stock_before',
        'stock_after',
        'unit_price_bs',
        'unit_price_usd',
        'reference',
        'notes',
    ];

    protected $casts = [
        'unit_price_bs' => 'decimal:2',
        'unit_price_usd' => 'decimal:2',
    ];

    // Relaciones
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    // Scopes
    public function scopeEntradas($query)
    {
        return $query->where('type', 'entrada');
    }

    public function scopeSalidas($query)
    {
        return $query->where('type', 'salida');
    }

    public function scopeAjustes($query)
    {
        return $query->where('type', 'ajuste');
    }

    // Accesores
    public function getMovementTypeColorAttribute()
    {
        return match($this->type) {
            'entrada' => 'green',
            'salida' => 'red',
            'ajuste' => 'yellow',
            'devolucion' => 'blue',
            default => 'gray'
        };
    }

    public function getMovementTypeIconAttribute()
    {
        return match($this->type) {
            'entrada' => 'fa-arrow-down',
            'salida' => 'fa-arrow-up',
            'ajuste' => 'fa-cog',
            'devolucion' => 'fa-undo',
            default => 'fa-circle'
        };
    }

    public function getMovementTypeTextAttribute()
    {
        return match($this->type) {
            'entrada' => 'Entrada',
            'salida' => 'Venta',
            'ajuste' => 'Ajuste',
            'devolucion' => 'Devolución',
            default => 'Desconocido'
        };
    }
}