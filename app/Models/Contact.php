<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'contact_number',
        'name',
        'email',
        'phone',
        'subject',
        'message',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($contact) {
            if (!$contact->contact_number) {
                $prefix = 'CON-' . now()->format('mY');
                $count  = static::whereYear('created_at', now()->year)
                                 ->whereMonth('created_at', now()->month)
                                 ->count() + 1;
                $contact->contact_number = $prefix . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
