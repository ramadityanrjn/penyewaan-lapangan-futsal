<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingReschedule extends Model
{
    protected $fillable = [
        'booking_id', 'old_field_id', 'old_date', 'old_start_time',
        'new_field_id', 'new_date', 'new_start_time', 'moved_by',
    ];
    protected $casts = ['old_date' => 'date', 'new_date' => 'date'];

    public function booking(): BelongsTo { 
        return $this->belongsTo(Booking::class); 
    }

    public function oldField(): BelongsTo { 
        return $this->belongsTo(Field::class, 'old_field_id'); 
    }

    public function newField(): BelongsTo { 
        return $this->belongsTo(Field::class, 'new_field_id'); 
    }
    
    public function mover(): BelongsTo { 
        return $this->belongsTo(User::class, 'moved_by'); 
    }
}
