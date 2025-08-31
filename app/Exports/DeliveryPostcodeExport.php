<?php

namespace App\Exports;

use App\Models\DeliveryPostcode;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DeliveryPostcodeExport implements FromCollection,WithHeadings
{

    public function headings():array{
        return[
            'id',
            'restaurant_id',
            'restaurant_name',
            'postcode',
            'city',
            'min_order',


        ];

    }



    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return DeliveryPostcode::all();
    }
}
