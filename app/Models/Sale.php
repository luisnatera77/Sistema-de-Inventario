<?php
// app/Models/Sale.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'client_id', 'user_id',
        'subtotal_bs', 'subtotal_usd', 'iva_bs', 'iva_usd',
        'total_bs', 'total_usd', 'exchange_rate',
        'payment_method', 'notes', 'status',
    ];

    protected $casts = [
        'subtotal_bs' => 'decimal:2',
        'subtotal_usd' => 'decimal:2',
        'iva_bs' => 'decimal:2',
        'iva_usd' => 'decimal:2',
        'total_bs' => 'decimal:2',
        'total_usd' => 'decimal:2',
        'exchange_rate' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($sale) {
            if (empty($sale->invoice_number)) {
                $sale->invoice_number = self::generateInvoiceNumber();
            }
        });
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'FAC-';
        $year = date('Y');
        $month = date('m');
        
        $lastSale = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->latest('id')
            ->first();

        $number = $lastSale ? intval(substr($lastSale->invoice_number, -6)) + 1 : 1;

        return $prefix . $year . $month . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', now());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    }
}