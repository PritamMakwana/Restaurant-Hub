<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\DeliveryPostcode;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class DeliveryPostcodeImport implements ToModel,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new DeliveryPostcode([
            'id' => $row['id'],
            'restaurant_id' => $row['restaurant_id'],
            'restaurant_name' => $row['restaurant_name'],
            'postcode' => $row['postcode'],
            'city' => $row['city'],
            'min_order' => $row['min_order'],

         ]);
     }
 }