<?php

namespace App\Http\Controllers;

use App\Models\HazardZone;

class MapController extends Controller
{
    public function index()
    {
        $zones = HazardZone::all()->map(fn (HazardZone $z) => [
            'id'         => $z->id,
            'name'       => $z->name,
            'risk'       => $z->risk_level,
            'lat'        => $z->latitude,
            'lng'        => $z->longitude,
            'households' => $z->households()->count(),
            'url'        => route('map.zone', $z),
        ]);

        return view('map.index', [
            'zones'  => $zones,
            'center' => config('bantaylokal.map'),
        ]);
    }

    public function show(HazardZone $zone)
    {
        return view('map.zone', [
            'zone'       => $zone,
            'households' => $zone->households()->withCount('residents')->orderBy('family_name')->get(),
        ]);
    }
}
