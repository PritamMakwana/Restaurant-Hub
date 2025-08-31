<?php

namespace App\Exports;

use App\Models\Restaurant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RestaurantExport implements FromCollection, WithHeadings
{

    public function headings():array{
        return[
        'id',
        'seller_id',
        'ownername',
        'restaurantname',
        'food_category_id',
        'category',
        'phone',
        'website',
        'email',
        'btw',
        'facebook',
        'twitter',
        'address',
        'postcode_id',
        'postcode',
        'city_id',
        'city',
        'delivery_start_time',
        'delivery_gap',
        'delivery_end_time',
        'preparationtime',
        'deliverytime',
        'minimumorder',
        'deliverby',
        'delivery_distance',
        'serves',
        'ispopular',
        'discount',
        'status',
        'res_image',
        'res_bannerimage',
        'latitude',
        'longitude',
        'delivery_discount_percentage',
        'takeaway_discount_percentage',
        'mollie_connection',
        'stripe_connection',
        'created_at',
        'updated_at',
        
        ];
        }


    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Restaurant::all();
    }
}
