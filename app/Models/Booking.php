<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Support\PhoneNumber;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'reference', 'source', 'user_id',
        'customer_name', 'customer_phone_display', 'customer_phone_normalised',
        'customer_email', 'customer_email_normalised',
        'vehicle_registration_display', 'vehicle_registration_normalised',
        'vehicle_type', 'vehicle_make', 'vehicle_model',
        'preferred_date', 'preferred_time_label', 'scheduled_for', 'notes', 'status',
        'assigned_to', 'cancellation_reason', 'status_changed_at',
        'privacy_consent', 'privacy_consent_at', 'marketing_consent', 'marketing_consent_at',
        'consent_version', 'internal_note', 'contacted_at', 'archived_at', 'idempotency_key',
    ];

    protected $casts = [
        'source' => BookingSource::class,
        'status' => BookingStatus::class,
        'preferred_date' => 'date',
        'scheduled_for' => 'datetime',
        'status_changed_at' => 'datetime',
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

    public function statusTransitions(): HasMany
    {
        return $this->hasMany(BookingStatusTransition::class);
    }

    public function assignedStaff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Bookings belonging to a customer: directly linked, or matched on the
     * normalised contact details for historical/guest bookings.
     */
    public function scopeForCustomer(Builder $query, User $user): Builder
    {
        return $query->where(function (Builder $q) use ($user) {
            $q->where('user_id', $user->id);
            if ($user->email !== null) {
                $q->orWhere('customer_email_normalised', mb_strtolower($user->email));
            }
            if ($user->phone_normalised !== null) {
                $q->orWhere('customer_phone_normalised', $user->phone_normalised);
            }
        });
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
