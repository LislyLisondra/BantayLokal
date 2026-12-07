<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resident extends Model
{
    protected $fillable = ['household_id', 'full_name', 'age', 'gender', 'occupation', 'special_vulnerability'];

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }
}
