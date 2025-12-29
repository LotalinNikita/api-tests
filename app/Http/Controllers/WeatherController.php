<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use GuzzleHttp\Client;
use Carbon\Carbon;

class WeatherController extends Controller
{
    public function index(Request $request)
    {
        // Город из query-параметра или дефолтный
        $city = $request->query('city', 'Ust-Kamenogorsk');

        // Координаты городов
        $coordinates = [
            'Ust-Kamenogorsk' => ['lat' => 49.95, 'lon' => 82.625],
            'Almaty' => ['lat' => 43.25, 'lon' => 76.95],
            'Astana' => ['lat' => 51.16, 'lon' => 71.45],
        ];

        // Названия городов на русском
        $citiesRu = [
            'Ust-Kamenogorsk' => 'Усть-Каменогорск',
            'Almaty' => 'Алматы',
            'Astana' => 'Астана',
        ];

        if (!isset($coordinates[$city])) {
            return "Город не найден. Попробуйте: " . implode(', ', array_keys($coordinates));
        }

        $cacheKey = 'weather_' . strtolower($city);

        // Кэшируем только если данные успешные
        $weather = Cache::remember($cacheKey, 600, function() use ($coordinates, $city) {
            $lat = $coordinates[$city]['lat'];
            $lon = $coordinates[$city]['lon'];

            $client = new Client();
            $url = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true";

            try {
                $response = $client->get($url, ['timeout' => 5]);
                $json = $response->getBody()->getContents();
                $data = json_decode($json, true);
                return $data['current_weather'] ?? null;
            } catch (\Exception $e) {
                return null; // не сохраняем ошибочные данные
            }
        });

        $displayCity = $citiesRu[$city] ?? $city;

        return view('index', compact('weather', 'displayCity', 'city'));
    }
}