<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ExchangeRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'rate',
        'date',
        'user_id',
        'active',
    ];

    protected $casts = [
        'date' => 'date',
        'active' => 'boolean',
        'rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener la tasa de cambio actual (la más reciente activa)
     */
    public static function getCurrentRate(): float
    {
        $rate = self::where('active', true)
            ->whereDate('date', '<=', Carbon::today())
            ->latest('date')
            ->first();

        // Si no hay tasa activa, buscar la última creada
        if (!$rate) {
            $rate = self::latest('date')->first();
        }

        return $rate ? (float) $rate->rate : 1.00;
    }

    /**
     * Obtener la tasa para una fecha específica
     */
    public static function getRateForDate($date): float
    {
        $rate = self::where('date', '<=', $date)
            ->where('active', true)
            ->latest('date')
            ->first();

        return $rate ? (float) $rate->rate : 1.00;
    }

    /**
     * Boot del modelo
     */
    protected static function boot()
    {
        parent::boot();

        // Cuando se crea una nueva tasa, desactivar las anteriores
        static::creating(function ($rate) {
            // Solo desactivar si la nueva tasa está activa
            if ($rate->active) {
                self::where('active', true)->update(['active' => false]);
            }
        });
    }

    /**
     * Scope para tasas activas
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope para una fecha específica
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }
}