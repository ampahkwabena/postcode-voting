<?php

namespace App\Services;

class  HCKeyService
{
    public static function getHCKeyAddresses($iso)
    {
        try {
            return self::findCountyByIso($iso);
        } catch (\Exception $e) {
            return [];
        }
    }

    private static function searchHCKeys($county)
    {
        $json = file_get_contents(storage_path('app/hckey/county.json'));
        $data = json_decode($json, true);

        $geometries = $data ?? [];
        $propertiesArray = [];

        foreach ($geometries as $geometry) {
            if (isset($value['properties']) && stripos($value['properties']['county'] ?? '', $county) !== false) {
                $propertiesArray[] = $value['properties'];
            }
        }
    }

    private static function findCountyByIso($iso)
    {
        $json = file_get_contents(app_path('hckey/county.json'));
        $data = json_decode($json, true);

        foreach ($data as $county) {
            if (isset($county['iso_3166_2']) && $county['iso_3166_2'] === $iso) {


                return $county;
            }
        }
        return null;
    }
}
