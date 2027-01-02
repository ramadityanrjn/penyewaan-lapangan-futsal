<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'type', 'method', 'amount', 'status',
        'gateway_ref', 'paid_at', 'received_by', 'checkout_url'
    ];
    protected $casts = ['paid_at' => 'datetime'];

    public function booking(): BelongsTo { 
        return $this->belongsTo(Booking::class); 
    }

    public function receiver(): BelongsTo { 
        return $this->belongsTo(User::class, 'received_by'); 
    }

    public function refund(): HasOne { 
        return $this->hasOne(Refund::class); 
    }
    
    public static function netRevenue($from = null, $to = null): int
    {
        $masuk = static::where('status', 'paid')
            ->when($from, fn ($q) => $q->where('paid_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('paid_at', '<=', $to))
            ->sum('amount');

        $keluar = \App\Models\Refund::where('status', 'completed')
            ->when($from, fn ($q) => $q->where('processed_at', '>=', $from))
            ->when($to, fn ($q) => $q->where('processed_at', '<=', $to))
            ->sum('amount');

        return (int) ($masuk - $keluar);
}
}