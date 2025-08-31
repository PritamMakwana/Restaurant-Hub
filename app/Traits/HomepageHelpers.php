<?php

namespace App\Traits;

use App\Models\CityPostcode;
use App\Models\CustomerAddress;
use App\Models\DeliveryPostcode;
use App\Models\Restaurant;
use App\Services\LocationService;
use Exception;
use TwitterPhp\RestApi;

trait HomepageHelpers
{
    /**
     * This function is used to get the nearby restaurants
     * @return Array
     */

    public function getNearbyRestaurants($ip)
    {
        try {
            if ($this->getUserPincode()) {
                $postCode = $this->getUserPincode();
            } else {
                $ipDetails = $this->getIpAddressDetails($ip);
                $postCode = $ipDetails['postcode'];
            }
            return $this->getNearbyRestaurantsUsingPostcode($postCode);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get neaby restaurant using latitude and longitude
     * @return Restaurant
     */

    public function getNearbyRestaurantsUsingLatLong($latitude, $longitude)
    {
        try {
            $postCode = (new LocationService())->getPincodeUsingLatLong($latitude, $longitude);
            if (!$postCode) {
                return [];
            }
            return $this->getNearbyRestaurantsUsingPostcode($postCode);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get nearby restaurants using Postcode
     * @return Restaurant
     */

    public function getNearbyRestaurantsUsingPostcode($postCode)
    {
        try {
            $currentPostcode = CityPostcode::where('postcode', $postCode)->first();
            if ($currentPostcode) {
                $restaurants = Restaurant::where('status', '1')->get();
                foreach ($restaurants as $restaurant) {
                    if ($restaurant['latitude'] == null || $restaurant['longitude'] == null) {
                        if ($restaurant['postcode'] != null) {
                            $locationService = new LocationService();
                            $latLong = $locationService->getLongLatUsingPincode($restaurant['postcode']);
                            $restaurant->update([
                                'latitude' => $latLong['latitude'],
                                'longitude' => $latLong['longitude'],
                            ]);
                        }
                    }
                }
                $locationService = new LocationService();
                $userLatLong = $locationService->getLongLatUsingPincode($currentPostcode['postcode']);
                $nearbyRestaurantIds = [];
                $nearbyCount = 0;
                $distances = [];
                foreach ($restaurants as $restaurant) {
                    if ($restaurant['delivery_distance'] != null) {
                        $distance = $this->getDistanceBetweenTwoLatLong($userLatLong['latitude'], $userLatLong['longitude'], $restaurant['latitude'], $restaurant['longitude']);
                        //dd($distance . ' ' . $restaurant['postcode']);
                        $distances[] = $distance;
                        if ($distance <= $restaurant['delivery_distance']) {
                            $nearbyRestaurantIds[] = $restaurant['id'];
                        }
                        $nearbyCount++;
                        if ($nearbyCount >= 4) {
                            break;
                        }
                    }
                }
                return Restaurant::whereIn('id', $nearbyRestaurantIds)->limit(5)->get();
            }
            return [];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function returns the distance between two LatLong
     * @param String $latitude1
     * @param String $longitude1
     * @param String $latitude2
     * @param String $longitude2
     */

    public function getDistanceBetweenTwoLatLong($latitude1, $longitude1, $latitude2, $longitude2)
    {
        $theta = $longitude1 - $longitude2;
        $distance = (sin(deg2rad($latitude1)) * sin(deg2rad($latitude2))) + (cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * cos(deg2rad($theta)));
        $distance = acos($distance);
        $distance = rad2deg($distance);
        $distance = $distance * 60 * 1.1515;
        return round($distance, 2);
    }

    /**
     * Get user Pincode Value
     */

    public function getUserPincode()
    {
        if (auth()->guard('web')->check()) {
            // if (auth()->guard('web')->user()->default_location_pincode != null) {
            //     return auth()->guard('web')->user()->default_location_pincode;
            // }
            $customerAddress = CustomerAddress::where('userable_id', auth()->user()->id)->first();
            return $customerAddress->postcode_register;
        }
        if (session()->get('user_pincode') != null) {
            return session()->get('user_pincode');
        }
        return false;
    }

    /**
     * Get Homepage Address Bar Value
     */

    public function getHomepageAddressValue($ip)
    {
        try {
            if ($this->getUserPincode()) {
                return $this->getUserPincode();
            }
            $ipDetails = $this->getIpAddressDetails($ip);
            return $ipDetails['city'] . ' ,' . $ipDetails['region'] . ' ,' . $ipDetails['postcode'];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to get the IP Address Details
     * @param String $ip
     */

    public function getIpAddressDetails($ip)
    {
        try {
            $details = $this->makeRequestToIpinfo($ip);

            $city = isset($details['city']) ? $details['city'] : '';
            $region = isset($details['region']) ? $details['region'] : '';
            $postcode = isset($details['postal']) ? $details['postal'] : '';
            return [
                'city' =>  $city,
                'region' => $region,
                'postcode' =>  $postcode,
            ];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to make the IP Info Request to the IPINFO.IO Server
     * @param String $ip
     * @return Array
     */

    public function makeRequestToIpinfo($ip)
    {
        try {
            $details = file_get_contents('https://ipinfo.io/' . $ip . '?token=ec77e97ec042a8');
            $addressDetails = json_decode($details, true);
            if (!isset($addressDetails['ip'])) {
                throw new Exception('Address Details Not Available');
            }

            if (isset($addressDetails['bogon']) && $addressDetails['bogon'] === true) {
                return [
                    'city' => '',
                    'postal' => '',
                    'region' => ''
                ];
            }
            return $addressDetails;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
