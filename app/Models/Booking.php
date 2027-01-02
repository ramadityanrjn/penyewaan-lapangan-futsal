<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    protected $fillable = [
        'code', 'user_id', 'guest_name', 'guest_phone', 'source', 'field_id',
        'play_date', 'start_time', 'end_time', 'price_per_hour', 'total_price',
        'dp_amount', 'status', 'expires_at', 'checked_in_at', 'cancelled_at', 'payment_option',
    ];
    protected $casts = [
        'play_date' => 'date', 'expires_at' => 'datetime',
        'checked_in_at' => 'datetime', 'cancelled_at' => 'datetime',
        'payment_option' => 'string',
    ];

    public function user(): BelongsTo { 
        return $this->belongsTo(User::class); 
    }

    public function field(): BelongsTo { 
        return $this->belongsTo(Field::class); 
    }

    public function slots(): HasMany {
        return $this->hasMany(BookingSlot::class); 
    }

    public function payments(): HasMany { 
        return $this->hasMany(Payment::class); 
    }

    public function refund(): HasOne {
        return $this->hasOne(Refund::class); 
    }
    
    public function reschedules(): HasMany {
        return $this->hasMany(BookingReschedule::class); 
    }

    public static function releaseExpired(): void {
        static::where('status', 'pending_payment')
            ->where('expires_at', '<=', now())
            ->pluck('id')
            ->each(fn ($id) => DB::transaction(function () use ($id) {
                $booking = static::lockForUpdate()->find($id);

                if ($booking?->status !== 'pending_payment') {
                    return;
                }

                $booking->update(['status' => 'expired']);
                $booking->slots()->delete();

                \App\Models\Payment::where('booking_id', $booking->id)
                    ->where('status', 'pending')
                    ->update(['status' => 'failed']);
            }));
    }

    public function paidAmount(): int
    {
        return (int) $this->payments()->where('status', 'paid')->sum('amount');
    }

    public function remaining(): int
    {
        return max(0, $this->total_price - $this->paidAmount());
    }

    public function paymentLabel(): string
    {
        return match ($this->status) {
            'pending_payment' => 'Menunggu Pembayaran',
            'expired' => 'Kedaluwarsa',
            'cancelled' => 'Dibatalkan',
            'no_show' => 'Tidak Hadir',
            default => $this->total_price > (int) ($this->paid_total ?? $this->paidAmount())
                ? 'Menunggu Pelunasan'
                : 'Lunas',
        };
    }

    public function canBeCancelled(): bool
    {
        return $this->status === 'pending_payment'
            || ($this->status === 'confirmed' && $this->play_date->isAfter(today()));
    }

    public function refundEstimate(): int
    {
        return max(0, $this->paidAmount() - intdiv($this->dp_amount * 25, 100));
    }

    // tutup booking yang jam mainnya sudah selesai
    public static function closeFinished(): void
    {
        static::where('status', 'checked_in')
            ->where(fn ($q) => $q->whereDate('play_date', '<', today())
                ->orWhere(fn ($q) => $q->whereDate('play_date', today())
                    ->where('end_time', '<=', now()->format('H:i:s'))))
            ->get()
            ->each(fn (Booking $b) => $b->update([
                'status' => $b->remaining() > 0 ? 'awaiting_settlement' : 'completed',
            ]));
    }
}
