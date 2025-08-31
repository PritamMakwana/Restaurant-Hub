<?php

namespace App\Exports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CategoryExport implements FromCollection,WithHeadings
{

    public function headings():array{
        return[
            'id',
            'restaurant_id',
            'restaurant_name',
            'category_name_en',
            'category_name_nl',
            'category_icon',
        ];

    }



    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Category::all();
    }
}
