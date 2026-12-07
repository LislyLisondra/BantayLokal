<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;


class WeatherService
{
    public function forecast(): ?array
    {
        return Cache::remember('weather.overview', 600, function () {
            try {
                $cfg = config('bantaylokal.weather');

                $response = Http::withoutVerifying()->timeout(10)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude'      => $cfg['lat'],
                    'longitude'     => $cfg['lng'],
                    'current'       => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,weather_code,wind_speed_10m,wind_direction_10m',
                    'hourly'        => 'temperature_2m,precipitation_probability,weather_code,is_day',
                    'daily'         => 'temperature_2m_max,temperature_2m_min',
                    'timezone'      => $cfg['timezone'],
                    'forecast_days' => 2,
                ]);

                return $response->successful() ? $this->transform($response->json(), $cfg) : null;
            } catch (\Throwable $e) {
                return null;
            }
        });
    }

    private function transform(array $d, array $cfg): array
    {
        $tz     = $cfg['timezone'];
        $cur    = $d['current'];
        $hourly = $d['hourly'];
        $now    = Carbon::parse($cur['time'], $tz);

        $i = array_search($now->copy()->startOfHour()->format('Y-m-d\TH:i'), $hourly['time'], true);
        $i = $i === false ? 0 : $i;

        [$label, $icon] = $this->describe((int) $cur['weather_code'], (bool) $cur['is_day']);

        
        $hours = [];
        foreach ([0, 2, 4, 6, 8, 10] as $step) {
            $idx = $i + $step;
            if (! isset($hourly['time'][$idx])) {
                break;
            }
            $code = (int) $hourly['weather_code'][$idx];
            $rain = (int) ($hourly['precipitation_probability'][$idx] ?? 0);
            $hours[] = [
                'label' => $step === 0 ? 'Now' : Carbon::parse($hourly['time'][$idx], $tz)->format('g A'),
                'icon'  => $this->describe($code, (bool) $hourly['is_day'][$idx])[1],
                'temp'  => (int) round($hourly['temperature_2m'][$idx]),
                'rain'  => $rain,
                'alert' => $code >= 95 || $rain >= 70,
            ];
        }

        return [
            'location'   => $cfg['label'],
            'date_label' => $now->format('l, F j'),
            'updated'    => $now->format('g:i A'),
            'temp'       => (int) round($cur['temperature_2m']),
            'feels_like' => (int) round($cur['apparent_temperature']),
            'condition'  => $label,
            'icon'       => $icon,
            'high'       => (int) round($d['daily']['temperature_2m_max'][0]),
            'low'        => (int) round($d['daily']['temperature_2m_min'][0]),
            'wind'       => (int) round($cur['wind_speed_10m']) . ' km/h ' . $this->compass((float) $cur['wind_direction_10m']),
            'humidity'   => (int) $cur['relative_humidity_2m'],
            'rain_chance'=> (int) ($hourly['precipitation_probability'][$i] ?? 0),
            'hours'      => $hours,
            'advisory'   => $this->generatedAdvisory($hourly, $i, $tz),
        ];
    }

   
    private function generatedAdvisory(array $hourly, int $start, string $tz): ?array
    {
        $end = min($start + 11, count($hourly['time']) - 1);

        $storm = [];
        $heavy = [];
        for ($k = $start; $k <= $end; $k++) {
            if ((int) $hourly['weather_code'][$k] >= 95) {
                $storm[] = $k;
            }
            if ((int) ($hourly['precipitation_probability'][$k] ?? 0) >= 80) {
                $heavy[] = $k;
            }
        }

        $window = function (array $idx) use ($hourly, $tz) {
            $a = Carbon::parse($hourly['time'][min($idx)], $tz);
            $b = Carbon::parse($hourly['time'][max($idx)], $tz)->addHour();
            return $a->format('g A') . ' – ' . $b->format('g A');
        };

        if ($storm) {
            return [
                'id' => null, 'type' => 'Thunderstorm', 'level' => 'warning',
                'title' => 'Possible thunderstorms',
                'message' => 'Lightning and gusty winds possible. Plan for indoor shelter.',
                'window' => $window($storm),
            ];
        }

        if ($heavy) {
            return [
                'id' => null, 'type' => 'Rain', 'level' => 'warning',
                'title' => 'Heavy rain likely',
                'message' => 'High chance of rain. Watch for flooding in low-lying and riverside areas.',
                'window' => $window($heavy),
            ];
        }

        return null;
    }

    
    private function describe(int $code, bool $day): array
    {
        return match (true) {
            $code === 0            => $day ? ['Clear sky', 'bi-sun'] : ['Clear night', 'bi-moon-stars'],
            $code === 1            => $day ? ['Mainly clear', 'bi-cloud-sun'] : ['Mainly clear', 'bi-cloud-moon'],
            $code === 2            => $day ? ['Partly cloudy', 'bi-cloud-sun'] : ['Partly cloudy', 'bi-cloud-moon'],
            $code === 3            => ['Overcast', 'bi-cloud'],
            in_array($code, [45, 48]) => ['Fog', 'bi-cloud-fog2'],
            in_array($code, [51, 53, 55, 56, 57]) => ['Drizzle', 'bi-cloud-drizzle'],
            in_array($code, [61, 63, 66, 80, 81]) => ['Rain', 'bi-cloud-rain'],
            in_array($code, [65, 67, 82]) => ['Heavy rain', 'bi-cloud-rain-heavy'],
            $code >= 95            => ['Thunderstorm', 'bi-cloud-lightning-rain'],
            default                => ['Cloudy', 'bi-cloud'],
        };
    }

    private function compass(float $deg): string
    {
        $points = ['N', 'NNE', 'NE', 'ENE', 'E', 'ESE', 'SE', 'SSE', 'S', 'SSW', 'SW', 'WSW', 'W', 'WNW', 'NW', 'NNW'];

        return $points[(int) round($deg / 22.5) % 16];
    }
}
