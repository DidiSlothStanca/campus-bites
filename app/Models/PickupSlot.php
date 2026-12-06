<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PickupSlot extends Model
{
    protected $fillable = [
        'label',
        'start_time',
        'end_time',
        'capacity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
