<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class ProductImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        return new Product([
            'id' => $row['id'],
            'restaurant_id' => $row['restaurant_id'],
            'restaurant_name' => $row['restaurant_name'],
            'category_id' => $row['category_id'],
            'category_name' => $row['category_name'],
            'subcategory_id' => $row['subcategory_id'],
            'model_nr' => $row['model_nr'],
            'product_name_en' => $row['product_name_en'],
            'product_name_nl' => $row['product_name_nl'],
            'product_name_fr' => $row['product_name_fr'],
            'product_name_ru' => $row['product_name_ru'],
            'product_code' => $row['product_code'],
            'ingredient_saus' => $row['ingredient_saus'],
            'product_size_en' => $row['product_size_en'],
            'product_size_nl' => $row['product_size_nl'],
            'product_size_fr' => $row['product_size_fr'],
            'product_size_ru' => $row['product_size_ru'],
            'selling_price' => $row['selling_price'],
            'discount_price' => $row['discount_price'],
            'product_slug' => $row['product_slug'],
            'product_tags' => $row['product_tags'],
            'long_descp_en' => $row['long_descp_en'],
            'long_descp_nl' => $row['long_descp_nl'],
            'long_descp_fr' => $row['long_descp_fr'],
            'long_descp_ru' => $row['long_descp_ru'],
            'product_thambnail' => $row['product_thambnail'],
            'hot_deals' => $row['hot_deals'],
            'featured' => $row['featured'],
            'special_offer' => $row['special_offer'],
            'special_deals' => $row['special_deals'],
            'tax' => $row['tax'],
            'status' => $row['status'],
        ]);
    }
}