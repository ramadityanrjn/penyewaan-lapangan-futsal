<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fields extends Model
{
    protected $fillable = [
        'fields_name',
        'type',
        'price_per_hour',
        'is_active' => 'boolean',
        'photo'
    ];
}
