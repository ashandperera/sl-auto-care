<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PricingType;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'service_category_id', 'name', 'slug', 'short_description', 'full_description',
        'pricing_type', 'price_minor', 'currency', 'estimated_duration_minutes',
        'active', 'featured', 'display_order', 'featured_image', 'seo_title', 'seo_description',
    ];

    protected $casts = [
        'pricing_type' => PricingType::class,
        'price_minor' => 'integer',
        'estimated_duration_minutes' => 'integer',
        'active' => 'boolean',
        'featured' => 'boolean',
        'display_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderBy('name');
    }

    public function money(): ?Money
    {
        if ($this->price_minor === null || ! $this->pricing_type->hasPrice()) {
            return null;
        }

        return new Money($this->price_minor, $this->currency);
    }

    public function priceLabel(): string
    {
        return match ($this->pricing_type) {
            PricingType::Enquiry => 'Price on enquiry',
            PricingType::StartingFrom => 'From '.($this->money()?->format() ?? 'enquiry'),
            PricingType::Fixed => $this->money()?->format() ?? 'Price on enquiry',
        };
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
