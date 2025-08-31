<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


class ProductExport implements FromCollection,WithHeadings
{
    public function headings():array{
        return[
            
            'id',
            'restaurant_id',
            'restaurant_name',
            'category_id',
            'category_name',
            'subcategory_id',
            'model_nr',
            'product_name_en',
            'product_name_nl',
            'product_name_fr',
            'product_name_ru',
            'product_code',
            'ingredient_saus',
            'product_size_en',
            'product_size_nl',
            'product_size_fr',
            'product_size_ru',
            'selling_price',
            'discount_price',
            'product_slug',
            'product_tags',
            'long_descp_en',
            'long_descp_nl',
            'long_descp_fr',
            'long_descp_ru',
            'product_thambnail',
            'hot_deals',
            'featured',
            'special_offer',
            'special_deals',
            'tax',
            'status',
        ];
    }
   
   /**
    * @return \Illuminate\Support\Collection
    */ 

    public function collection()
    {
        return Product::all();
    }
}
