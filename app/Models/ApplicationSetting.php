<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationSetting extends Model
{
    protected $fillable = [
        'key',
        'group',
        'type',
        'value',
        'label',
        'is_placeholder',
    ];

    protected $casts = [
        'is_placeholder' => 'boolean',
    ];

    /** Decode the stored value according to its declared type. */
    public function typedValue(): mixed
    {
        return match ($this->type) {
            'bool' => filter_var($this->value, FILTER_VALIDATE_BOOLEAN),
            'int' => $this->value === null ? null : (int) $this->value,
            'json' => $this->value === null ? null : json_decode($this->value, true),
            default => $this->value,
        };
    }
}
