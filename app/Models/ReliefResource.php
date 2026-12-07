<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReliefResource extends Model
{
    protected $fillable = ['name', 'location', 'category', 'unit', 'total', 'available', 'date_added'];

    protected $casts = ['date_added' => 'date'];

    public const CATEGORIES = [
        'Food Supplies',
        'Medical Supplies',
        'Emergency Supplies',
        'Rescue Equipment',
        'Shelter',
        'Power & Equipment',
        'Communication Equipment',
        'Sanitation',
    ];

    /** Low stock = 20% or less of the total remains. */
    public function isLowStock(): bool
    {
        return $this->total > 0 && ($this->available / $this->total) <= 0.20;
    }
}
