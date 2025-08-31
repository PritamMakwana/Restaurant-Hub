<?php

namespace App\Imports;

use App\Models\MultiImg;
use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\Product;
use Maatwebsite\Excel\Concerns\WithHeadingRow;




class MultiImgImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new MultiImg([
            'id' => $row['id'],
            'product_id' => $row['product_id'],
            'photo_name' => $row['photo_name'],
        ]);
    }
}
