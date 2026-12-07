<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Household extends Model
{
    public const RISK_LEVELS = ['High', 'Moderate', 'Low'];

    protected $fillable = ['household_no', 'family_name', 'contact_number', 'risk_level', 'purok', 'street_address'];

    public function residents(): HasMany
    {
        return $this->hasMany(Resident::class);
    }
}
