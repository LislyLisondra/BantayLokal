<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class HazardZone extends Model
{
    protected $fillable = ['name', 'purok', 'risk_level', 'hazard_details', 'latitude', 'longitude'];

    protected $casts = ['latitude' => 'float', 'longitude' => 'float'];

   
    public function households(): Builder
    {
        return Household::query()
            ->where('purok', $this->purok)
            ->where('risk_level', $this->risk_level);
    }
}
