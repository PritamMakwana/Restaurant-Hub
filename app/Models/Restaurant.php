<?php

namespace App\Models;

use App\Models\Review;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Services\RestaurantRatingService;

class Restaurant extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $appends = ['restaurant_ratings'];

    protected $table = "restaurants";

    public function products()
    {

        return $this->hasMany(Product::class, 'restaurant_id');
    }

    // for geting openings hour in restaurant info


    public function openingshours()
    {
        return $this->hasOne(Openingshour::class, 'restaurant_id', 'id');
    }

    public function sellers()
    {
        return $this->hasOne(Seller::class, 'id', 'seller_id');
    }

    public function food_categories()
    {
        return $this->hasOne(FoodCategory::class, 'id', 'food_category_id');
    }

    public function city_postcodes()
    {
        return $this->hasMany(CityPostcode::class, 'id', 'postcode_id');
    }

    public function category()
    {
        return $this->hasMany(Category::class, 'restaurant_id');
    }

    





    /**
     * This function is used to get the Restaurant Orders
     */

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Reviews
     */

    public function review()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Restaurant Image
     */

    public function getResImageAttribute($image)
    {
        return url($image);
    }

    /**
     * Get Average Rating
     */

    public function getRestaurantRatingsAttribute()
    {
        return (new RestaurantRatingService($this->id))->getRatings();
    }

    /**
     * Restaurant Banner Image
     */

    public function getResBannerimageAttribute($image)
    {
        return url($image);
    }

    
    public function resturantGiftCard()
    {
        return $this->hasMany(ResturantGiftCard::class, 'restaurant_id');
    }

    
}