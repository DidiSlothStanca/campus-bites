<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Canteen extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'owner_username',
        'owner_password',
        'location',
        'open_hours',
        'description',
        'badge_label',
        'image_url',
        'is_open',
    ];

    protected $hidden = [
        'owner_password',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
        ];
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
