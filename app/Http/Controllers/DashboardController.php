<?php

namespace App\Http\Controllers;

use App\Models\Advisory;
use App\Models\Household;
use App\Models\Incident;
use App\Models\Resident;
use App\Services\WeatherService;

class DashboardController extends Controller
{
    public function index(WeatherService $weatherService)
    {
        $weather = $weatherService->forecast();

        
        $alerts = [];
        if ($weather && $weather['advisory']) {
            $alerts[] = $weather['advisory'];
        }

        foreach (Advisory::active()->latest()->get() as $a) {
            $alerts[] = [
                'id'      => $a->id,
                'type'    => $a->type,
                'level'   => $a->level,
                'title'   => $a->title,
                'message' => $a->message,
                'window'  => $a->ends_at ? 'Until ' . $a->ends_at->format('M j, g:i A') : null,
            ];
        }

        return view('dashboard', [
            'weather'    => $weather,
            'alerts'     => $alerts,
            'residents'  => Resident::count(),
            'households' => Household::count(),
            'incidents'  => Incident::whereDate('reported_at', today())->count(),
        ]);
    }
}
