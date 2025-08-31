<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\CartApiController;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Models\FoodCategory;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\CustomerAddress;

use App\Traits\RestaurantDataTrait;
use App\Traits\CartHelperTrait;
use Exception;

class IndexApiController extends Controller
{

    use CartHelperTrait, RestaurantDataTrait;

    /**
     * This function is used to get the restaurants page
     * 
     *  @param String $restaurantId
     * @method GET api/product/restaurantpage
     * @return Json
     */

    public function resPageDetails($restaurantId)
    {

        try {
            // get restaurant page details from RestaurantDataTrait Traits
            $data = $this->getAPiRestaurantData($restaurantId);
            $return = ['data' =>  $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {

            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This function is used to get all restaurants
     * 
     * @method GET api/get-restaurant-by-dishes-id
     * @param String $foodCategoryId
     * @return Json  
     */

    public function gridRestaurantPage($foodCategoryId)
    {
        try {
            $dishes = FoodCategory::find($foodCategoryId);
            $restaurants = Restaurant::where('status', '1')
                ->where('food_category_id', $foodCategoryId)->get();

            $data = [
                'restaurants' => $restaurants,
                'dishes' => $dishes,
            ];

            $return = ['data' =>  $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to get all restaurants
     * 
     * @method GET api/get-restaurants-by-category
     * @param String $category
     * @return Json  
     */

    public function getRequestFilteredCategory($category)
    {
        try {

            if ($category == 'all') {
                $restaurants = Restaurant::where('status', '1')->get();
            } else {
                $restaurants = Restaurant::where('status', '1')
                    ->where('food_category_id', $category)->get();
            }

            $data = [
                'restaurants' => $restaurants,

            ];

            $return = ['data' =>  $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This function is used to get the products
     * 
     *  @param String $id
     * @method GET api/product/view/modal
     * @return Json
     */
    public function productViewAjax($id)
    {

        try {

            $product = Product::findOrFail($id);
            $product->applyDiscountIfNull();

            if (empty($product->product_size_en) && empty($product->ingredient_saus)) {
                $cartApiController = new CartApiController();

                $request = new Request();

                $request->merge([
                    'product_id' => $product->id,
                    "product_name" => $product->product_name_en,
                    'quantity' => 1,
                    'size' => '',
                    'saus' => ''

                ]);

                $cartApiController->addToCart($request);
            }

            $size = $product->product_size_en;
            $product_size = explode(',', $size);

            $saus = $product->ingredient_saus;
            $ing_saus = explode(',', $saus);

            $data = [
                'product' => $product,
                'size' => $product_size,
                'saus' => $ing_saus,
            ];

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to show the User Orders Page
     * @method GET api/user/orders
     * @return Renderable
     */
    public function showUserOrders()
    {
        try {
            $orders = auth()->user()->customerOrders()->orderBy('id', 'DESC')->get();
            foreach ($orders as $order) {
                $order->order_status = getOrderStatusDisplayName($order->order_status);
                $customerAddressId = $order->customer_address_id;

                $customerAddress = CustomerAddress::select(
                    'name',
                    'phone_number',
                    'address_register',
                    'city_register',
                    'postcode_register'
                )->where('id', $customerAddressId)->first();
                
                if($customerAddress) {
                    $order->customer_address = $customerAddress;
                } else {
                    $order->customer_address = NULL;
                }
                $orderItems = $order->orderItems()->get();
                $order->orderItems = $orderItems;
            }

            $return = ['data' => $orders, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to get category
     * @method GET api/get-food-category
     * @return Renderable
     */
    public function getFoodCategory()
    {
        try {
            $foodCategories = FoodCategory::cursor()->filter(function (FoodCategory $foodCategory) {
                $foodCategory->count = Restaurant::where('status', '1')
                    ->where('food_category_id', $foodCategory->id)->count();
                return $foodCategory;
            });
            $data = [
                'food_categories' => $foodCategories,
            ];
            $return = ['data' =>  $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
