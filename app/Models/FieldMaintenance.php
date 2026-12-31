<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FieldMaintenance extends Model
{
    protected $fillable = ['field_id', 'starts_at', 'ends_at', 'reason', 'created_by'];
    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function field(): BelongsTo { 
        return $this->belongsTo(Field::class); 
    }
    
    public function creator(): BelongsTo { 
        return $this->belongsTo(User::class, 'created_by'); 
    }

    public function slots(): HasMany { 
        return $this->hasMany(BookingSlot::class, 'closure_id'); 
    }
}
