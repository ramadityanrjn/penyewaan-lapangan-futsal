<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingSlot extends Model
{
    protected $fillable = ['field_id', 'play_date', 'start_time', 'booking_id', 'closure_id'];
    protected $casts = ['play_date' => 'date'];

    public function field(): BelongsTo { 
        return $this->belongsTo(Field::class); 
    }

    public function booking(): BelongsTo { 
        return $this->belongsTo(Booking::class); 
    }
    
    public function closure(): BelongsTo {
        return $this->belongsTo(FieldMaintenance::class, 'closure_id'); 
    }
}
