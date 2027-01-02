<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $fillable = [
        'booking_id', 'payment_id', 'amount', 'status', 'bank_name',
        'account_number', 'account_holder', 'processed_by', 'processed_at',
    ];
    protected $casts = ['account_number' => 'encrypted', 'processed_at' => 'datetime'];

    public function booking(): BelongsTo { 
        return $this->belongsTo(Booking::class); 
    }

    public function payment(): BelongsTo { 
        return $this->belongsTo(Payment::class); 
    }

    public function processor(): BelongsTo { 
        return $this->belongsTo(User::class, 'processed_by'); 
    }

    public function scopeDone($query, $from, $to)
    {
        return $query->where('status', 'processed')
            ->whereDate('processed_at', '>=', $from)
            ->whereDate('processed_at', '<=', $to);
    }
}
