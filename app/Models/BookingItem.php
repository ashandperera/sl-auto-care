<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PricingType;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id', 'service_id', 'name_snapshot', 'pricing_type_snapshot',
        'price_snapshot_minor', 'currency_snapshot',
    ];

    protected $casts = [
        'pricing_type_snapshot' => PricingType::class,
        'price_snapshot_minor' => 'integer',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function money(): ?Money
    {
        if ($this->price_snapshot_minor === null) {
            return null;
        }

        return new Money($this->price_snapshot_minor, $this->currency_snapshot);
    }
}
