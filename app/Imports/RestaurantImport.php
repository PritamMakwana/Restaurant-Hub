<?php

namespace App\Imports;

use App\Models\Restaurant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;

class RestaurantImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {

        $deliveryStartTime = $this->parseDateTime($row['delivery_start_time']);
        $deliveryEndTime = $this->parseDateTime($row['delivery_end_time']);
        $createdAt = $this->parseDateTime($row['created_at']);
        $updatedAt = $this->parseDateTime($row['updated_at']);


        return new Restaurant([
            
            'id' => $row['id'],
            'seller_id' => $row['seller_id'],
            'ownername' => $row['ownername'],
            'restaurantname' => $row['restaurantname'],
            'food_category_id' => $row['food_category_id'],
            'category' => $row['category'],
            'phone' => $row['phone'],
            'website' => $row['website'],
            'email' => $row['email'],
            'btw' => $row['btw'],
            'facebook' => $row['facebook'],
            'twitter' => $row['twitter'],
            'address' => $row['address'],
            'postcode_id' => $row['postcode_id'],
            'postcode' => $row['postcode'],
            'city_id' => $row['city_id'],
            'city' => $row['city'],
            'delivery_start_time' => $row['delivery_start_time'],
            'delivery_gap' => $row['delivery_gap'],
            'delivery_end_time' => $row['delivery_end_time'],
            'preparationtime' => $row['preparationtime'],
            'deliverytime' => $row['deliverytime'],
            'minimumorder' => $row['minimumorder'],
            'deliverby' => $row['deliverby'],
            'delivery_distance' => $row['delivery_distance'],
            'serves' => $row['serves'],
            'ispopular' => $row['ispopular'],
            'discount' => $row['discount'],
            'status' => $row['status'],
            'res_image' => $row['res_image'],
            'res_bannerimage' => $row['res_bannerimage'],
            'latitude' => $row['latitude'],
            'longitude' => $row['longitude'],
            'delivery_discount_percentage' => $row['delivery_discount_percentage'],
            'takeaway_discount_percentage' => $row['takeaway_discount_percentage'],
            'mollie_connection' => $row['mollie_connection'],
            'stripe_connection' => $row['stripe_connection'],
            'created_at' => $row['created_at'],
            'updated_at' => $row['updated_at'],   //
        ]);
    }



/**
     * Parse a datetime string or return null if invalid.
     *
     * @param string|null $value
     * @return string|null
     */
    private function parseDateTime($value)
    {
        try {
            return $value ? Carbon::parse($value)->toDateTimeString() : null;
        } catch (\Exception $e) {
            // Log the error or handle it as needed
            return null;
        }
    }
}