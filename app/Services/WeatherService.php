<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class WeatherService
{
    /**
     * URL API Satelit Meteorologi Open-Meteo (Slide 09: External API Integration)
     */
    protected string $baseUrl = 'https://api.open-meteo.com/v1/forecast';

    /**
     * Ambil data cuaca real-time satelit berdasarkan koordinat geospasial
     */
    public function getWeather(float $latitude, float $longitude, bool $forceRefresh = false): array
    {
        // Kunci cache berbasis koordinat presisi 2 desimal
        $cacheKey = sprintf('live_weather_%.2f_%.2f', $latitude, $longitude);

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        // Cache selama 5 menit agar tetap cepat namun selalu up-to-date real-time
        return Cache::remember($cacheKey, now()->addMinutes(5), function () use ($latitude, $longitude) {
            try {
                // Request live satelit ke Open-Meteo dengan timeout 4 detik (Slide 09)
                $response = Http::timeout(4)->get($this->baseUrl, [
                    'latitude'  => $latitude,
                    'longitude' => $longitude,
                    'current'   => 'temperature_2m,relative_humidity_2m,apparent_temperature,is_day,weather_code,wind_speed_10m,wind_direction_10m',
                    'timezone'  => 'auto',
                ]);

                if ($response->successful()) {
                    $current = $response->json('current') ?? [];
                    $weatherCode = (int) ($current['weather_code'] ?? 0);
                    $meta = $this->mapWeatherDetails($weatherCode, (bool) ($current['is_day'] ?? 1));

                    $temp = (float) ($current['temperature_2m'] ?? 28.0);
                    $feelsLike = (float) ($current['apparent_temperature'] ?? $temp);
                    $humidity = (int) ($current['relative_humidity_2m'] ?? 75);
                    $windSpeed = (float) ($current['wind_speed_10m'] ?? 0.0);

                    return [
                        'temperature_c'    => $temp,
                        'feels_like_c'     => $feelsLike,
                        'humidity'         => $humidity,
                        'wind_speed'       => $windSpeed,
                        'wind_speed_kmh'   => $windSpeed,
                        'wind_direction'   => (int) ($current['wind_direction_10m'] ?? 0),
                        'weather_code'     => $weatherCode,
                        'condition'        => $meta['id'],
                        'weather_desc'     => $meta['id'],
                        'condition_en'     => $meta['en'],
                        'icon'             => $meta['icon'],
                        'is_day'           => (bool) ($current['is_day'] ?? 1),
                        'source'           => 'Open-Meteo Satellite Live API',
                        'is_live'          => true,
                        'observed_at'      => Carbon::now()->format('H:i') . ' WIB',
                    ];
                }
            } catch (\Throwable $e) {
                Log::warning("WeatherService fallback used for ({$latitude}, {$longitude}): " . $e->getMessage());
            }

            // Fallback aman jika server offline atau API gagal merespons (Slide 09)
            return [
                'temperature_c'    => 29.0,
                'feels_like_c'     => 32.0,
                'humidity'         => 78,
                'wind_speed'       => 10.5,
                'wind_speed_kmh'   => 10.5,
                'wind_direction'   => 90,
                'weather_code'     => 2,
                'condition'        => 'Cerah Berawan',
                'weather_desc'     => 'Cerah Berawan',
                'condition_en'     => 'Partly Cloudy',
                'icon'             => '⛅',
                'is_day'           => true,
                'source'           => 'Offline Telemetry Fallback',
                'is_live'          => false,
                'observed_at'      => Carbon::now()->format('H:i') . ' WIB',
            ];
        });
    }

    /**
     * Konversi kode standar meteorologi internasional (WMO Weather Code)
     * ke bahasa Indonesia, bahasa Inggris, dan ikon cuaca yang cocok
     */
    protected function mapWeatherDetails(int $code, bool $isDay = true): array
    {
        return match ($code) {
            0 => [
                'id'   => 'Cerah Terang',
                'en'   => 'Clear Sky',
                'icon' => $isDay ? '☀️' : '🌙',
            ],
            1 => [
                'id'   => 'Sebagian Besar Cerah',
                'en'   => 'Mainly Clear',
                'icon' => $isDay ? '🌤️' : '☁️',
            ],
            2 => [
                'id'   => 'Cerah Berawan',
                'en'   => 'Partly Cloudy',
                'icon' => '⛅',
            ],
            3 => [
                'id'   => 'Mendung Tebal',
                'en'   => 'Overcast',
                'icon' => '☁️',
            ],
            45, 48 => [
                'id'   => 'Berkabut Maritim',
                'en'   => 'Foggy / Marine Mist',
                'icon' => '🌫️',
            ],
            51, 53, 55 => [
                'id'   => 'Gerimis Halus',
                'en'   => 'Light Drizzle',
                'icon' => '🌦️',
            ],
            61, 63, 65 => [
                'id'   => 'Hujan Basah',
                'en'   => 'Rain Showers',
                'icon' => '🌧️',
            ],
            71, 73, 75 => [
                'id'   => 'Hujan Butiran Es',
                'en'   => 'Hail / Snow Flurries',
                'icon' => '🌨️',
            ],
            80, 81, 82 => [
                'id'   => 'Hujan Deras di Laut',
                'en'   => 'Violent Rain Showers',
                'icon' => '⛈️',
            ],
            95, 96, 99 => [
                'id'   => 'Badai Petir Tropis',
                'en'   => 'Severe Thunderstorm',
                'icon' => '⚡',
            ],
            default => [
                'id'   => 'Kondisi Bervariasi',
                'en'   => 'Variable Conditions',
                'icon' => '🌊',
            ],
        };
    }
}
