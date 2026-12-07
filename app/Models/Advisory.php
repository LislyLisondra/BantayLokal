<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Advisory extends Model
{
    public const TYPES = ['LPA', 'High Tide', 'Thunderstorm', 'Flood', 'Typhoon', 'Other'];
    public const LEVELS = ['info' => 'Information', 'warning' => 'Warning', 'danger' => 'Danger'];

    protected $fillable = ['type', 'title', 'message', 'level', 'starts_at', 'ends_at'];

    protected $casts = ['starts_at' => 'datetime', 'ends_at' => 'datetime'];

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }
}
