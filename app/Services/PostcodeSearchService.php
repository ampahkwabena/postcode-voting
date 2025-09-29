<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PostcodeSearchService
{
    public static function getPostcodeAddresses($postcode)
    {
        try {
            return self::searchPostcodes($postcode);
        } catch (\Exception $e) {
            return [];
        }
    }


    private static function searchPostcodes($postcode)
    {
        $response = Http::get(config('services.postcode_api.url'), [
            'text' => $postcode,
            'limit' => config('services.postcode_api.limit', 5),
            'apiKey' => config('services.postcode_api.key'),
            'type' => 'postcode'
        ]);

        // dd($response->json()['features']);

        if ($response->successful()) {
            return $response->json()['features'] ?? [];
        }

        return [];
    }
}
