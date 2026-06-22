<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\InvoiceStatus;
use App\Support\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'number', 'booking_id', 'created_by', 'status',
        'customer_name', 'customer_phone_display', 'customer_email', 'vehicle_label',
        'subtotal_minor', 'discount_minor', 'tax_minor', 'total_minor', 'currency',
        'notes', 'pdf_path', 'issued_at', 'paid_at',
    ];

    protected $casts = [
        'status' => InvoiceStatus::class,
        'subtotal_minor' => 'integer',
        'discount_minor' => 'integer',
        'tax_minor' => 'integer',
        'total_minor' => 'integer',
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function subtotal(): Money
    {
        return Money::of((int) $this->subtotal_minor, $this->currency);
    }

    public function discount(): Money
    {
        return Money::of((int) $this->discount_minor, $this->currency);
    }

    public function tax(): Money
    {
        return Money::of((int) $this->tax_minor, $this->currency);
    }

    public function total(): Money
    {
        return Money::of((int) $this->total_minor, $this->currency);
    }

    public function hasPdf(): bool
    {
        return $this->pdf_path !== null;
    }
}
