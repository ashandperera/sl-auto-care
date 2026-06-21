<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'reference', 'source',
        'customer_name', 'customer_phone_display', 'customer_phone_normalised',
        'customer_email', 'customer_email_normalised',
        'vehicle_registration_display', 'vehicle_registration_normalised',
        'vehicle_type', 'vehicle_make', 'vehicle_model',
        'preferred_date', 'preferred_time_label', 'notes', 'status',
        'privacy_consent', 'privacy_consent_at', 'marketing_consent', 'marketing_consent_at',
        'consent_version', 'internal_note', 'contacted_at', 'archived_at', 'idempotency_key',
    ];

    protected $casts = [
        'source' => BookingSource::class,
        'status' => BookingStatus::class,
        'preferred_date' => 'date',
        'privacy_consent' => 'boolean',
        'marketing_consent' => 'boolean',
        'privacy_consent_at' => 'datetime',
        'marketing_consent_at' => 'datetime',
        'contacted_at' => 'datetime',
        'archived_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function mailLogs(): HasMany
    {
        return $this->hasMany(MailLog::class);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    public function isContacted(): bool
    {
        return $this->contacted_at !== null;
    }

    public function isArchived(): bool
    {
        return $this->archived_at !== null;
    }

    public function scopeNotArchived(Builder $query): Builder
    {
        return $query->whereNull('archived_at');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $normalisedPhone = PhoneNumber::normalise($term);

        return $query->where(function (Builder $q) use ($term, $normalisedPhone) {
            $q->where('reference', 'like', "%{$term}%")
                ->orWhere('customer_name', 'like', "%{$term}%")
                ->orWhere('customer_phone_display', 'like', "%{$term}%");
            if ($normalisedPhone !== null) {
                $q->orWhere('customer_phone_normalised', $normalisedPhone);
            }
        });
    }
}
