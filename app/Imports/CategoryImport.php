<?php

namespace App\Imports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoryImport implements ToModel,WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Category([
            'id' => $row['id'],
            'restaurant_id' => $row['restaurant_id'],
            'restaurant_name' => $row['restaurant_name'],
            'category_name_en' => $row['category_name_en'],
            'category_name_nl' => $row['category_name_nl'],
            'category_icon' => $row['category_icon'],

        ]);
    }
}
