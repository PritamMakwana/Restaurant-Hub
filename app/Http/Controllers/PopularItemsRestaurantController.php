<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Category;
use App\Models\FoodCategory;
use Exception;

class PopularItemsRestaurantController extends Controller
{

    const REQUEST_PIN = '20510etj';

    public function __construct(Request $request)
    {
        // if ($request->header('request_pin') != self::REQUEST_PIN) {
        //     abort(response()->json(['success' => false, 'message' => 'Invalid Request!'], 403));
        // }
    }

    /**
     * This function is used to return the Restaurants
     * @method GET /details/restaurants
     * @return JSON
     */
    public function getRestaurants()
    {
        try {
            $restaurants = Restaurant::get();
            return response()->json(['success' => true, 'data' => $restaurants]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * This function is used to return the Restaurants
     * @method GET /details/popular-dishes
     * @return JSON
     */

    public function getDishes()
    {
        $dishes = FoodCategory::get();
            return response()->json([
                'data' => $dishes
            ]);
    }

    /**
     * This function is used to get the popular categories
     * @method GET /details/popular-category
     */

    public function getCategory()
    {
        try {
            $category = Category::paginate(10);
            return response()->json(['success' => true, 'data' => $category]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
