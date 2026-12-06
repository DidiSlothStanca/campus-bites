<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuRating extends Model
{
    protected $fillable = [
        'menu_id',
        'rating',
        'reviewer_name',
        'comment',
        'photo_path',
        'review_status',
        'owner_reply',
        'replied_at',
        'rater_token',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'replied_at' => 'datetime',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
