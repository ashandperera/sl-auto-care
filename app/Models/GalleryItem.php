<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\GalleryCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'title', 'category', 'image_path', 'thumbnail_path', 'alt_text',
        'caption', 'display_order', 'published',
    ];

    protected $casts = [
        'category' => GalleryCategory::class,
        'published' => 'boolean',
        'display_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('display_order')->orderByDesc('id');
    }
}
