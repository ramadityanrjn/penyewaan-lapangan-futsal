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
}