<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingStatusTransition extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'booking_id', 'changed_by', 'from_status', 'to_status', 'reason', 'created_at',
    ];

    protected $casts = [
        'from_status' => BookingStatus::class,
        'to_status' => BookingStatus::class,
        'created_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
