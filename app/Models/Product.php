<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = "products";

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }


    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'subcategory_id', 'id');
    }



    public function getProduct()
    {

        $records = DB::table('products')->select(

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
        )->get()->toArray();

        return $records;
    } // end function


    // subcategory
    public function restaurants()
    {

        return $this->belongsTo(Restaurant::class, 'restaurant_id', 'id');
    }


    public function categories()
    {

        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    /**
     * product_thambnail
     */

    public function getProductThambnailAttribute($image)
    {
        return url($image);
    }


    // apply discount from restaurants table if the product discount is null 
    public function applyDiscountIfNull()
    {
        if ($this->discount_price === null) {
            $this->setAttribute('discount_price', optional($this->restaurants)->discount);
        }
    }
}