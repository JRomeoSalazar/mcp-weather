<?php

namespace Jorge\McpWeather\Mcp\Weather;

use GuzzleHttp;
use Mcp\Capability\Attribute\McpTool;

class WeatherElements
{
    /**
     * Fetches the weather of a city.
     * 
     * @param string $city City name
     * @return string The weather in the city
     */
    #[McpTool(name: 'fetch-weather', description: 'Tool to fetch the weather of a city')]
    public function fetchWeather(string $city): string
    {
        $results = $this->getGeocoding($city);
        if (count($results) === 0) {
            return "No se encontró información para la ciudad {$city}";
        }
        $geocoding = $results['results'][0];
        $latitude = $geocoding['latitude'];
        $longitude = $geocoding['longitude'];
        $weather = $this->getWeather($latitude, $longitude);

        return $weather;
    }

    private function getGeocoding(string $city): array
    {
        $url = "https://geocoding-api.open-meteo.com/v1/search?name={$city}&count=1&language=en&format=json";
        $client = new GuzzleHttp\Client();
        $res = $client->request('GET', $url);
        $body = $res->getBody();

        return json_decode($body, true);
    }

    private function getWeather(float $latitude, float $longitude): string
    {
        $url = "https://api.open-meteo.com/v1/forecast?latitude={$latitude}&longitude={$longitude}&hourly=temperature_2m&current=temperature_2m,precipitation,is_day,rain&timezone=auto&forecast_days=1";
        $client = new GuzzleHttp\Client();
        $res = $client->request('GET', $url);

        return $res->getBody();
    }
}
