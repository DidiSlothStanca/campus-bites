<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'canteen_id',
        'student_id',
        'student_name',
        'student_id_number',
        'order_type',
        'pickup_time',
        'pickup_slot_id',
        'delivery_location',
        'payment_method',
        'payment_status',
        'payment_proof',
        'paid_at',
        'total_price',
        'status',
        'completed_at',
        'cancelled_at',
        'cancelled_reason',
        'status_updated_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'status_updated_at' => 'datetime',
        ];
    }

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function pickupSlot(): BelongsTo
    {
        return $this->belongsTo(PickupSlot::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusEvents(): HasMany
    {
        return $this->hasMany(OrderStatusEvent::class)->latest();
    }

    public function isCancelled(): bool
    {
        return $this->status === 'Cancelled';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'Completed';
    }
}
