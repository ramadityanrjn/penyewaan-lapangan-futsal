<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    protected $fillable = ['fields_name', 'surface_type', 'price_per_hour', 'is_active', 'photo', 'description'];
    protected $casts = ['is_active' => 'boolean'];

    public function bookings(): HasMany { 
        return $this->hasMany(Booking::class); 
    }
    
    public function slots(): HasMany {
        return $this->hasMany(BookingSlot::class); 
    }

    public function closures(): HasMany {
        return $this->hasMany(FieldMaintenance::class); 
    }
}