<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImageImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $productIdentifier = $row['id']; // Change this as needed
        $restaurantId    = $row['restaurant_id'];
        $restaurantName = $row['restaurant_name'];
        $productName = $row['product_name_en'];
        $imageUrl        = $row['product_thambnail'];
        
        


        $product = Product::where('restaurant_id', $restaurantId)
                          ->where('id', $productIdentifier) // Replace 'identifier_column' with your actual unique product column
                          ->where('restaurant_name', $restaurantName)
                          ->where('product_name_en', $productName)
                          ->first();

        if ($product) {
            // Directly update the product's image column with the external URL
            $product->product_thambnail = $imageUrl;
            $product->save();
        }
    }
}
