<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class FoodCategory extends Model
{
    use HasFactory;

    public $timestamps = true;
    protected $fillable = [
        'foodcategory',
        'food_category_name_nl',
        'food_category_name_fr',
        'food_category_name_ru',
        'food_category_slug',
        'fc_image',
        'fc_features',
        'fc_averageprice',
    ];

    public function restaurant()
    {
        return $this->hasMany(Restaurant::class, 'food_category_id');
    }

    /**
     * Food Category Image
     */

    public function getFcImageAttribute($image)
    {
        return url($image);
    }
}
