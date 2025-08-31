<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [

        'seller_id',
        'restaurant_id',
        'restaurant_name',
        'category_name_en',
        'category_name_nl',
        'category_name_fr',
        'category_name_ru',
        'category_icon',
    ];

    protected $table = "categories";

    public function subCategories()
    {

        return $this->hasMany(SubCategory::class, 'category_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function restaurant()
    {
        return $this->hasOne(Restaurant::class, 'id', 'restaurant_id');
    }


    /**
     * category_icon
     */

    public function getCategoryIconAttribute($image)
    {
        return url($image);
    }
}
