<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'payment_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'shipping_address',
        'subtotal',
        'tax',
        'total',
        'status',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (!$order->order_number) {
                $prefix = 'ORD-' . now()->format('mY');
                $count  = static::whereYear('created_at', now()->year)
                                 ->whereMonth('created_at', now()->month)
                                 ->count() + 1;
                $order->order_number = $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
            if (!$order->payment_id) {
                $prefix = 'PAY-' . now()->format('mY');
                $count  = static::whereYear('created_at', now()->year)
                                 ->whereMonth('created_at', now()->month)
                                 ->count() + 1;
                $order->payment_id = $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
