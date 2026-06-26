<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRequest extends Model
{
    protected $fillable = [
        'service_id',
        'request_number',
        'customer_name',
        'customer_email',
        'customer_phone',
        'address',
        'property_type',
        'message',
        'preferred_date',
        'status',
    ];

    protected $casts = [
        'preferred_date' => 'date',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($request) {
            if (!$request->request_number) {
                $prefix = 'REQ-' . now()->format('mY');
                $count  = static::whereYear('created_at', now()->year)
                                 ->whereMonth('created_at', now()->month)
                                 ->count() + 1;
                $request->request_number = $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
