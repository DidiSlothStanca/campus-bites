<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'canteen_id',
        'name',
        'category',
        'description',
        'price',
        'image_url',
        'is_available',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'is_available' => 'boolean',
            'stock' => 'integer',
        ];
    }

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(MenuImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(MenuRating::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(MenuRating::class)
            ->where('review_status', 'approved')
            ->where(function ($query) {
                $query->whereNotNull('comment')->orWhereNotNull('photo_path');
            })
            ->latest();
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest();
    }

    public function isSoldOut(): bool
    {
        return $this->stock <= 0;
    }
}
