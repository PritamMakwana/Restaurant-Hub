<?php

namespace App\Imports;

use App\Models\Category;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CategoryImageImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $categoryIdentifier = $row['id']; // Change this as needed
        $restaurantId = $row['restaurant_id'];
        $restaurantName = $row['restaurant_name'];
        $categoryName = $row['category_name_en'];
        $imageUrl = $row['category_icon'];
        
        


        $category = Category::where('id', $categoryIdentifier)
                        ->where('restaurant_id', $restaurantId) // Replace 'identifier_column' with your actual unique product column
                        ->where('restaurant_name', $restaurantName)
                        ->where('category_name_en', $categoryName)
                        ->first();

        if ($category) {
            // Directly update the product's image column with the external URL
            $category->category_icon = $imageUrl;
            $category->save();
        }
    }
}
