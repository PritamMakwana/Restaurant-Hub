<?php

namespace App\Exports;

use App\Models\Openingshour;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OpeningshourExport implements FromCollection, WithHeadings
    {
    public function headings():array{
        return[
        'id',
        'restaurant_id',
        'restaurantname',
        'payment_type',
        'admin_commission',
        'delivery_commission',
        'featured_promocost',
        'specialoffer_discount',
        'btw_takeaway_delivery',
        'btw_restaurant',
        'timing1_monday',
        'timing2_monday',
        'timing3_monday',
        'timing4_monday',
        'timing1_tudesday',
        'timing2_tudesday',
        'timing3_tudesday',
        'timing4_tudesday',
        'timing1_wednesday',
        'timing2_wednesday',
        'timing3_wednesday',
        'timing4_wednesday',
        'timing1_thursday',
        'timing2_thursday',
        'timing3_thursday',
        'timing4_thursday',
        'timing1_friday',
        'timing2_friday',
        'timing3_friday',
        'timing4_frisday',
        'timing1_saturday',
        'timing2_saturday',
        'timing3_saturday',
        'timing4_saturday',
        'timing1_sunday',
        'timing2_sunday',
        'timing3_sunday',
        'timing4_sunday',
        'created_at',
        'updated_at',
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Openingshour::all();
    }
}
