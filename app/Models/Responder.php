<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Responder extends Model
{
    protected $fillable = ['name', 'initials', 'color', 'assigned_area', 'equipment', 'vhf_channel', 'phone', 'available'];

    protected $casts = ['available' => 'boolean'];

    /** 0917-501-2210 → tel:+639175012210 */
    public function getTelUriAttribute(): string
    {
        $digits = preg_replace('/\D+/', '', $this->phone);

        return 'tel:' . (str_starts_with($digits, '0') ? '+63' . substr($digits, 1) : '+' . $digits);
    }
}