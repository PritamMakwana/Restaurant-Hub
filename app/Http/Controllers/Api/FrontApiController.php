<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Category, CustomerAddress, DeliveryPostcode, Product};
use App\Models\FoodCategory;
use App\Models\Openingshour;
use App\Models\Restaurant;
use App\Traits\HomepageHelpers;
use App\Traits\CheckoutTrait;
use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;

class FrontApiController extends Controller
{

  use HomepageHelpers, CheckoutTrait;

  /**
   * Get the nearby restaurants according to the Pincode
   * @method GET api/details/get-homepage-details
   * @param Request $request
   * @return JSON
   */

  public function homepageDetails(Request $request)
  {
    try {
      $request->validate(['latitude' => 'required', 'longitude' => 'required']);
      $restaurants = Restaurant::where('status', 1)->limit(10)->get();
      $nearbyRestaurants = $this->getNearbyRestaurantsUsingLatLong($request->latitude, $request->longitude);
      // $dishes = FoodCategory::limit(10)->get();
      $category = Category::limit(10)->get();
      $hotDeals = Product::where(['hot_deals' => 1])->groupBy('category_name')->get();

      $dishes = FoodCategory::cursor()->filter(function (FoodCategory $foodCategory) {
        $foodCategory->count = Restaurant::where('status', '1')
          ->where('food_category_id', $foodCategory->id)->count();
        return $foodCategory;
      });
      $restaurantData = [
        'restaurants' => $restaurants,
        'nearbyRestaurants' => $nearbyRestaurants,
        'dishes' => $dishes,
        'category' => $category,
        'hot_deals' => $hotDeals
      ];
      $return = ['data' => $restaurantData, 'type' => 'success'];
      return responseMessage($return);
    } catch (Exception $e) {
      $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
      return responseMessage($return);
    }
  }

  /**
   * Get the oping time and closing time a particular restaurant 
   * @method GET api/details/restaurant/get-time-slot
   * @param Request $restaurantId
   * @return JSON
   */

  public function getTimeSlot($restaurantId)
  {
    try {
      $timingRes = Openingshour::where('restaurant_id', $restaurantId)->first();
      if ($timingRes) {
        $currentDay = Carbon::now()->format('l');

        if ($currentDay == 'Tuesday') {
          $currentDay = 'tudesday';
        }
        $currentDayColumns = [
          'timing1_' . strtolower($currentDay),
          'timing2_' . strtolower($currentDay),
          'timing3_' . strtolower($currentDay),
        ];

        if ($currentDay === 'Friday') {
          $currentDayColumns[] = 'timing4_frisday';
        } else {
          $currentDayColumns[] = 'timing4_' . strtolower($currentDay);
        }

        $currentDayData = [];
        foreach ($currentDayColumns as $key => $column) {
          $currentDayData['timing' . $key + 1] = $timingRes->{$column};
        }

        $currentDay = Carbon::now()->format('l');
        $currentDayData['day'] = $currentDay;

        $deliveryTimings = $this->getRestaurantDeliveryGap($restaurantId);

        $data = [
          'openingClosingTiming' => $currentDayData,
          'deliveryTimings' => $deliveryTimings
        ];

        $return = ['data' => $data, 'type' => 'success'];
        return responseMessage($return);
      } else {
        $message = 'Restaurant Not Found';
        $return = ['data' => [], 'type' => 'success', 'errorMessage' => $message];
        return responseMessage($return);
      }
    } catch (Exception $e) {
      $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
      return responseMessage($return);
    }
  }

    /**
     * This function is used to check the minimum value requirement by the Cart
     * @method POST /api/details/change-order-type/
     * @param Request
     * @return JSON
     */
    public function changeOrderType(Request $request)
    {
        try {
            $request->validate([
                'restaurant_id' => 'required',
                'type' => 'required',
            ]);
            $minmunOrderAmount = NULL;
            if ($request->type === 'is_takeaway') {
              $minmunOrderAmount = Restaurant::where('id',$request->restaurant_id)->first()->minimumorder;
            } else {
              $customerAddress = CustomerAddress::where('id',$request->address_id)->first();
              $delivery = DeliveryPostcode::select('id', 'min_order')->where([
                  'restaurant_id' => $request->restaurant_id,
                  'postcode' => $customerAddress->postcode_register,
                  'city' => $customerAddress->city_register,
              ])->first();
              if($delivery) {
                $minmunOrderAmount = $delivery->min_order;
              }
            }
            $return = ['data' => $minmunOrderAmount, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

     /**
     * Get the Order Time
     * @method POST /api/details/get-delivery-timings
     * @param Request $request
     * @return JSON
     */

     public function getdeliveryTimings(Request $request)
     {
         try {
             $request->validate(['restaurant_id' => 'required|integer|exists:restaurants,id', 'date' => 'required']);
             $day = date('l', strtotime($request->date));
             $deliveryTimings = $this->getRestaurantDeliveryGap($request->restaurant_id, $day);
             $return = ['data' => $deliveryTimings, 'type' => 'success'];
            return responseMessage($return);
         } catch (Exception $e) {
             return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
         }
     }
}
