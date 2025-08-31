<?php

namespace App\Imports;

use App\Models\Openingshour;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class OpeningshourImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Openingshour([

        'id' => $row['id'],
        'restaurant_id' => $row['restaurant_id'],
        'restaurantname' => $row['restaurantname'],
        'payment_type' => $row['payment_type'],
        'admin_commission' => $row['admin_commission'],
        'delivery_commission' => $row['delivery_commission'],
        'featured_promocost' => $row['featured_promocost'],
        'specialoffer_discount' => $row['specialoffer_discount'],
        'btw_takeaway_delivery' => $row['btw_takeaway_delivery'],
        'btw_restaurant' => $row['btw_restaurant'],
        'timing1_monday' => $row['timing1_monday'],
        'timing2_monday' => $row['timing2_monday'],
        'timing3_monday' => $row['timing3_monday'],
        'timing4_monday' => $row['timing4_monday'],
        'timing1_tudesday' => $row['timing1_tudesday'],
        'timing2_tudesday' => $row['timing2_tudesday'],
        'timing3_tudesday' => $row['timing3_tudesday'],
        'timing4_tudesday' => $row['timing4_tudesday'],
        'timing1_wednesday' => $row['timing1_wednesday'],
        'timing2_wednesday' => $row['timing2_wednesday'],
        'timing3_wednesday' => $row['timing3_wednesday'],
        'timing4_wednesday' => $row['timing4_wednesday'],
        'timing1_thursday' => $row['timing1_thursday'],
        'timing2_thursday' => $row['timing2_thursday'],
        'timing3_thursday' => $row['timing3_thursday'],
        'timing4_thursday' => $row['timing4_thursday'],
        'timing1_friday' => $row['timing1_friday'],
        'timing2_friday' => $row['timing2_friday'],
        'timing3_friday' => $row['timing3_friday'],
        'timing4_frisday' => $row['timing4_frisday'],
        'timing1_saturday' => $row['timing1_saturday'],
        'timing2_saturday' => $row['timing2_saturday'],
        'timing3_saturday' => $row['timing3_saturday'],
        'timing4_saturday' => $row['timing4_saturday'],
        'timing1_sunday' => $row['timing1_sunday'],
        'timing2_sunday' => $row['timing2_sunday'],
        'timing3_sunday' => $row['timing3_sunday'],
        'timing4_sunday' => $row['timing4_sunday'],
        'created_at' => $row['created_at'],
        'updated_at' => $row['updated_at'],
                    //
        ]);
    }
}
