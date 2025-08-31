<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class LocationService
{

    private $pincode;

    const GMAP_API = "https://maps.googleapis.com/maps/api/";
    const GMAP_GEOCODE = "geocode/";
    const FORMAT = "json?";
    const API_KEY = "AIzaSyBeLNjaHZ5DELKxoI3AO5OdiqyRrbcvQrg";

    public function __construct()
    {
    }

    /**
     * This function is used to get the longitude, latitude using Pincode
     * @return Array
     */

    public function getLongLatUsingPincode($pincode)
    {
        try {
            $this->pincode = $pincode;
            $defaultCountry = getConfig('operating_country');
            if (!$defaultCountry) {
                throw new Exception('Please Set Default Country In Configurations');
            }
            $query = http_build_query([
                'address' => $this->pincode,
                'components' => 'country:' . getConfig('operating_country'),
                'key' => self::API_KEY
            ]);
            $endpoint = self::GMAP_API . self::GMAP_GEOCODE . self::FORMAT . $query;
            $response = Http::get($endpoint);
            $response->throw();
            $decodedResponse = json_decode($response, true);
            if (!isset($decodedResponse['results'][0]['geometry']['location']['lat']) || !isset($decodedResponse['results'][0]['geometry']['location']['lng'])) {
                return [
                    'latitude' => null,
                    'longitude' => null,
                ];
            }
            return [
                'latitude' => $decodedResponse['results'][0]['geometry']['location']['lat'],
                'longitude' => $decodedResponse['results'][0]['geometry']['location']['lng'],
            ];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get Pincode using Lat Long
     * @param String $latitude
     * @param String $longitude
     * @return String $pincode
     */

    public function getPincodeUsingLatLong($latitude, $longitude)
    {
        try {
            $query = http_build_query([
                'latlng' => $latitude . ',' . $longitude,
                'components' => 'postal_code',
                'key' => self::API_KEY
            ]);
            $endpoint = self::GMAP_API . self::GMAP_GEOCODE . self::FORMAT . $query;
            $response = Http::get($endpoint);
            $response->throw();
            $decodedResponse = json_decode($response, true);
            if (!isset($decodedResponse['results'][0]['address_components'])) {
                return false;
            }
            $addressComponents = $decodedResponse['results'][0]['address_components'];
            foreach ($addressComponents as $addressComponent) {
                foreach ($addressComponent['types'] as $type) {
                    if ($type == 'postal_code') {
                        return $addressComponent['short_name'];
                    }
                }
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
