<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffAccessLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'username', 'ip', 'user_agent', 'result', 'context', 'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
