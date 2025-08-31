<?php

namespace App\Services;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Review;
use Exception;

class RestaurantRatingService
{

    private $ratings;
    private $foodRatings;
    private $locationRatings;
    private $serviceRatings;
    private $priceRatings;


    public function __construct($restaurantId)
    {
        $this->ratings = Review::where('restaurant_id', $restaurantId)->get();
        $this->setRatings();
    }

    public function setRatings()
    {
        $this->setFoodRatings();
        $this->setLocationRatings();
        $this->setServiceRatings();
        $this->setPriceRatings();
    }

    public function getRatings()
    {
        return [
            'total_reviews' => $this->ratings->count(),
            'average_rating' => round(($this->foodRatings + $this->locationRatings + $this->serviceRatings + $this->priceRatings) / 4, 2),
            'food_ratings' => $this->foodRatings,
            'location_ratings' => $this->locationRatings,
            'service_ratings' => $this->serviceRatings,
            'price_ratings' => $this->priceRatings,
        ];
    }

    public function setFoodRatings()
    {
        try {
            $fiveStars = $this->ratings->where('food_rating', 5)->count();
            $fourStars = $this->ratings->where('food_rating', 4)->count();
            $threeStars = $this->ratings->where('food_rating', 3)->count();
            $twoStars = $this->ratings->where('food_rating', 2)->count();
            $oneStars = $this->ratings->where('food_rating', 1)->count();
            if (($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars) != 0) {
                $this->foodRatings = round((5 * $fiveStars + 4 * $fourStars + 3 * $threeStars + 2 * $twoStars + 1 * $oneStars) / ($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars), 2);
            } else {
                $this->foodRatings = 0;
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
    public function setLocationRatings()
    {
        try {
            $fiveStars = $this->ratings->where('location_rating', 5)->count();
            $fourStars = $this->ratings->where('location_rating', 4)->count();
            $threeStars = $this->ratings->where('location_rating', 3)->count();
            $twoStars = $this->ratings->where('location_rating', 2)->count();
            $oneStars = $this->ratings->where('location_rating', 1)->count();
            if (($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars) != 0) {
                $this->locationRatings = round((5 * $fiveStars + 4 * $fourStars + 3 * $threeStars + 2 * $twoStars + 1 * $oneStars) / ($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars), 2);
            } else {
                $this->locationRatings = 0;
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
    public function setServiceRatings()
    {
        try {
            $fiveStars = $this->ratings->where('service_rating', 5)->count();
            $fourStars = $this->ratings->where('service_rating', 4)->count();
            $threeStars = $this->ratings->where('service_rating', 3)->count();
            $twoStars = $this->ratings->where('service_rating', 2)->count();
            $oneStars = $this->ratings->where('service_rating', 1)->count();
            if (($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars) != 0) {
                $this->serviceRatings = round((5 * $fiveStars + 4 * $fourStars + 3 * $threeStars + 2 * $twoStars + 1 * $oneStars) / ($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars), 2);
            } else {
                $this->serviceRatings = 0;
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
    public function setPriceRatings()
    {
        try {
            $fiveStars = $this->ratings->where('price_rating', 5)->count();
            $fourStars = $this->ratings->where('price_rating', 4)->count();
            $threeStars = $this->ratings->where('price_rating', 3)->count();
            $twoStars = $this->ratings->where('price_rating', 2)->count();
            $oneStars = $this->ratings->where('price_rating', 1)->count();
            if (($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars) != 0) {
                $this->priceRatings = round((5 * $fiveStars + 4 * $fourStars + 3 * $threeStars + 2 * $twoStars + 1 * $oneStars) / ($fiveStars + $fourStars + $threeStars + $twoStars + $oneStars), 2);
            } else {
                $this->priceRatings = 0;
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
