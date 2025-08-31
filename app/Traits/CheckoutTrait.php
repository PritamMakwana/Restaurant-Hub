<?php

namespace App\Traits;

use App\Facades\Cart;
use App\Models\CustomerAddress;
use App\Models\DeliveryPostcode;
use App\Models\Openingshour;
use App\Models\Product;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\Carts;
use DateInterval;
use DateTime;
use Exception;

trait CheckoutTrait
{
    /**
     * This function is used to detect if the restaurant is open or not
     * It uses the openingshours data
     * It uses checkOpeningHours function to check for Opening Hours
     * @return Boolean
     */

    public function checkIfRestaurantOpen($restaurantId)
    {
        $preparationTime = \App\Models\Restaurant::select('preparationtime')->where('id', $restaurantId)->firstOrFail();
        $checkIfStoreOpenForTodayTimings = $this->checkOpeningHours($preparationTime['preparationtime'], $restaurantId);
        return $checkIfStoreOpenForTodayTimings;
    }

    /**
     * This function is used to check if the store is open or not
     * It uses getStoreOpeningHours
     * @param PreparationTime, RestaurantId
     * @return Boolean
     */

    public function checkOpeningHours($preparationTime, $restaurantId)
    {
        $timings = $this->getStoreOpeningHours($restaurantId);
        $preparationTime = trim(substr($preparationTime, 0, strpos($preparationTime, ":")));
        $currentTime = date('H:i');
        $time = new DateTime($currentTime);
        $time->add(new DateInterval('PT' . $preparationTime . 'M'));
        $now = $time->format('H:i');
        $open = false;
        foreach ($timings as $timing) {
            if ($timing != 'closed' && $now <= $timing) {
                $open = true;
            }
        }
        return $open;
    }

    /**
     * This function is used to get the opening hours
     */

    public function getStoreOpeningHours($restaurantId, $specifidDay = null)
    {
        $hours = Openingshour::where('restaurant_id', $restaurantId)->firstOrFail();
        $today = ($specifidDay != null) ? $specifidDay : date('l');
        switch ($today) {
            case "Monday":
                return [
                    $hours['timing1_monday'],
                    $hours['timing2_monday'],
                    $hours['timing3_monday'],
                    $hours['timing4_monday'],
                ];
                break;
            case "Tuesday":
                return [
                    $hours['timing1_tudesday'],
                    $hours['timing2_tudesday'],
                    $hours['timing3_tudesday'],
                    $hours['timing4_tudesday'],
                ];
                break;
            case "Wednesday":
                return [
                    $hours['timing1_wednesday'],
                    $hours['timing2_wednesday'],
                    $hours['timing3_wednesday'],
                    $hours['timing4_wednesday'],
                ];
                break;
            case "Thursday":
                return [
                    $hours['timing1_thursday'],
                    $hours['timing2_thursday'],
                    $hours['timing3_thursday'],
                    $hours['timing4_thursday'],
                ];
                break;
            case "Friday":
                return [
                    $hours['timing1_friday'],
                    $hours['timing2_friday'],
                    $hours['timing3_friday'],
                    $hours['timing4_frisday'],
                ];
                break;
            case "Saturday":
                return [
                    $hours['timing1_saturday'],
                    $hours['timing2_saturday'],
                    $hours['timing3_saturday'],
                    $hours['timing4_saturday'],
                ];
                break;
            case "Sunday":
                return [
                    $hours['timing1_sunday'],
                    $hours['timing2_sunday'],
                    $hours['timing3_sunday'],
                    $hours['timing4_sunday'],
                ];
                break;
        }
    }

    /**
     * This function is used to get the minimum order time
     * @method RestaurantId
     * @return DateTime
     */

    public function getOrderTime($restaurantId)
    {
        $preparationTime = \App\Models\Restaurant::select('preparationtime')->where('id', $restaurantId)->firstOrFail();

        $timeParts = explode(':', $preparationTime['preparationtime']);
        $minutes = (int) trim($timeParts[0]);

        return \Carbon\Carbon::now()->addMinutes($minutes)->format('h:i');
    }

    /**
     * This function is used to get the minimum order value
     * @param OrderType, CustomerAddressId, RestaurantId
     * @return Array
     */

    public function checkMinimumOrderValue($type, $customerAddressId = null, $cartToken = null)
    {
        $restaurantDetails = $this->getCartItemsRestaurantDetails($cartToken);

        // this is for api
        if ($cartToken != null) {

            $cart = Carts::where('cart_token', $cartToken)->first();

            if ($cart->sub_total > 0) {
                if ($type == 'is_delivery') {
                    $customerAddress = CustomerAddress::findOrFail($customerAddressId);
                    $delivery = DeliveryPostcode::select('id', 'min_order')->where([
                        'restaurant_id' => $restaurantDetails['restaurant_id'],
                        'postcode' => $customerAddress['postcode_register'],
                        'city' => $customerAddress['city_register'],
                    ])->first();

                    if (!$delivery) {
                        return [
                            'success' => false,
                            'min_order_value' => null,
                            'message' => 'Delivery Not Available On Selected Address',
                        ];
                    }
                    if ($cart->sub_total < $delivery['min_order']) {
                        return [
                            'success' => false,
                            'min_order_value' => $delivery['min_order'],
                            'message' => 'Minimum Order Value Is: €' . $delivery['min_order'],
                        ];
                    }
                    return [
                        'success' => true,
                        'delivery_discount' => session()->get('delivery_discount_percentage'),
                        'min_order_value' => $delivery['min_order'],
                    ];
                } elseif ($type == 'is_takeaway') {
                    $restaurant = Restaurant::select('minimumorder')->where('id', $restaurantDetails['restaurant_id'])->firstOrFail();
                    if (!$restaurant) {
                        return [
                            'success' => false,
                            'min_order_value' => null,
                        ];
                    }
                    if ($cart->sub_total < $restaurant['minimumorder']) {
                        return [
                            'success' => false,
                            'min_order_value' => $restaurant['minimumorder'],
                            'message' => 'Minimum Order Value Is: ' . $restaurant['minimumorder'],
                        ];
                    }
                    return [
                        'success' => true,
                        'takeaway_discount' => session()->get('takeaway_discount_percentage'),
                        'min_order_value' => $restaurant['minimumorder'],
                    ];
                }
            } else {
                return [
                    'success' => false,
                    'min_order_value' => 'Product may not be added in this cart',
                ];
            }
        }

        // this is for web 
        if (Cart::subtotal() > 0) {
            if ($type == 'is_delivery') {
                $customerAddress = CustomerAddress::findOrFail($customerAddressId);
                $delivery = DeliveryPostcode::select('id', 'min_order')->where([
                    'restaurant_id' => $restaurantDetails['restaurant_id'],
                    'postcode' => $customerAddress['postcode_register'],
                    'city' => $customerAddress['city_register'],
                ])->first();
                if (!$delivery) {
                    return [
                        'success' => false,
                        'min_order_value' => null,
                        'message' => 'Delivery Not Available On Selected Address',
                    ];
                }
                if (Cart::subtotal() < $delivery['min_order']) {
                    return [
                        'success' => false,
                        'min_order_value' => $delivery['min_order'],
                        'message' => 'Minimum Order Value Is: €' . $delivery['min_order'],
                    ];
                }
                return [
                    'success' => true,
                    'delivery_discount' => session()->get('delivery_discount_percentage'),
                    'min_order_value' => $delivery['min_order'],
                ];
            } elseif ($type == 'is_takeaway') {
                $restaurant = Restaurant::select('minimumorder')->where('id', $restaurantDetails['restaurant_id'])->firstOrFail();
                if (!$restaurant) {
                    return [
                        'success' => false,
                        'min_order_value' => null,
                    ];
                }
                if (Cart::subtotal() < $restaurant['minimumorder']) {
                    return [
                        'success' => false,
                        'min_order_value' => $restaurant['minimumorder'],
                        'message' => 'Minimum Order Value Is: ' . $restaurant['minimumorder'],
                    ];
                }
                return [
                    'success' => true,
                    'takeaway_discount' => session()->get('takeaway_discount_percentage'),
                    'min_order_value' => $restaurant['minimumorder'],
                ];
            }
        }
    }

    /**
     * This function is used to check if delivery is available on an particular Postcode
     * @param RestaurantID, PostcodeID
     * @return Boolean
     */

    public function checkIfOrderDeliveryAvailableOnPostcode($restaurantId, $postcode)
    {
        $delivery = DeliveryPostcode::where([
            'restaurant_id' => $restaurantId,
            'postcode' => $postcode
        ])->first();
        return ($delivery != null) ? true : false;
    }

    /**
     * This function is used to check if delivery is available on an particular Postcode
     * @param RestaurantID, PostcodeID
     * @return Boolean
     */

    public function getDeliveryAvailablePostcode($restaurantId)
    {
        $postcodes = DeliveryPostcode::where('restaurant_id', $restaurantId)->get();
        return $postcodes;
    }



    /**
     * This function is used to get the Restaurant Details from the Cart
     * @return Array
     */

    public function getCartItemsRestaurantDetails($cartToken = null)
    {
        if ($cartToken != null) {

            $cartsArray = Carts::where('cart_token', $cartToken)->first();
            $cartItem = $cartsArray->cartItems()->first();
            $productDetail = Product::findOrFail($cartItem->product_id);
            return [
                'restaurant_id' => $productDetail['restaurant_id'],
                'restaurant_name' => $productDetail['restaurant_name'],
                'seller_id' => $this->getSellerIdFromRestaurantId($productDetail['restaurant_id'])
            ];
        }

        $cartsArray = Cart::content()->toArray();
        $key = array_key_first($cartsArray);
        $productDetail = Product::findOrFail($cartsArray[$key]['product_id']);
        return [
            'restaurant_id' => $productDetail['restaurant_id'],
            'restaurant_name' => $productDetail['restaurant_name'],
            'seller_id' => $this->getSellerIdFromRestaurantId($productDetail['restaurant_id'])
        ];
    }

    /**
     * This function is used to get the seller ID from restaurant ID
     */

    public function getSellerIdFromRestaurantId($restaurantId)
    {
        try {
            return Restaurant::where('id', $restaurantId)->value('seller_id');
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to check if the Mollie Payment Is Available for Restaurant
     * @return Boolean
     */

    public function ifRestaurantMollieEnabled($restaurantId)
    {
        try {
            $restaurantSeller = Restaurant::findOrFail($restaurantId);
            $seller = Seller::findOrFail($restaurantSeller['seller_id']);
            if ($seller['mollie_enabled'] == '0') {
                return false;
            }
            if ($seller['mollie_token'] != null) {
                $tokenData = json_decode($seller['mollie_token'], true);
                if (!isset($tokenData['profile_id']) || !isset($tokenData['refresh_token']) || !isset($tokenData['auth_code'])) {
                    return false;
                }
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to check if user have addresses or not
     * @return Boolean
     */

    public function checkIfUserHaveAddress()
    {
        try {
            if (auth()->guard('web')->check()) {
                if (auth()->guard('web')->user()->customerAddresses()->count() === 0) {
                    return false;
                }
                return true;
            }
            if (auth()->guard('guest')->check()) {
                if (auth()->guard('guest')->user()->customerAddresses()->count() === 0) {
                    return false;
                }
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get restaurant delivery Gap
     */

    public function getRestaurantDeliveryGap($id, $specificDay = false)
    {
        try {
            $storeOpeningHours = $this->getStoreOpeningHours($id);
            $now = null;
            if ($specificDay) {
                $now = $this->getSpecificDayOpeningHour($id, $specificDay);
            } else {
                $storeOpen = $this->checkIfRestaurantOpen($id);
                if (!$storeOpen) {
                    return false;
                }
                $now = time();
            }
            $restaurant = Restaurant::where('id', $id)->firstOrFail();
            $preparationTime = trim(str_replace(":00 min", "", $restaurant['preparationtime']));
            $deliveryTime = trim(str_replace(":00 min", "", $restaurant['deliverytime']));
            $addSeconds = ($preparationTime + $deliveryTime) * 60;
            $deliveryGap = $restaurant['delivery_gap'] * 60;
            $timings = [];
            if ($storeOpeningHours[0] != 'closed') {
                if ($now < strtotime($storeOpeningHours[1])) {
                    $startTimestamp = ($now < strtotime($storeOpeningHours[0])) ? strtotime($storeOpeningHours[0]) + $addSeconds : $now + $addSeconds;
                    for ($i = $startTimestamp; $i <= strtotime($storeOpeningHours[1]); $i += $deliveryGap) {
                        $timings[] = date('H:i', $i);
                    }
                }
            }
            if ($storeOpeningHours[2] != 'closed') {
                if ($now < strtotime($storeOpeningHours[3])) {
                    $startTimestamp = ($now < strtotime($storeOpeningHours[2])) ? strtotime($storeOpeningHours[2]) + $addSeconds : $now + $addSeconds;
                    for ($i = $startTimestamp; $i <= strtotime($storeOpeningHours[3]); $i += $deliveryGap) {
                        $timings[] = date('H:i', $i);
                    }
                }
            }
            return $timings;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Check Restaurant Fully Closed Days
     * @param Int $restaurantId
     * @return Array
     */

    public function getRestaurantClosedDays($restaurantId, $asString = false)
    {
        try {
            $hours = Openingshour::where('restaurant_id', $restaurantId)->firstOrFail();
            $days = ['monday', 'tudesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
            $fullyClosedDays = [];
            foreach ($days as $key => $day) {
                $isOpen = [];
                for ($i = 1; $i <= 4; $i++) {
                    $isOpen[] = ($hours['timing' . $i . '_' . $day] == 'closed') ? false : true;
                }
                if (!in_array(true, $isOpen)) {
                    $fullyClosedDays[] = $key;
                }
            }
            return ($asString) ? implode(',', $fullyClosedDays) : $fullyClosedDays;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Check if restaurant first opening hour
     * @return String
     */

    public function getSpecificDayOpeningHour($restaurantId, $day)
    {
        try {
            $storeOpeningHours = $this->getStoreOpeningHours($restaurantId, $day);
            if ($storeOpeningHours[0] != 'closed') {
                return strtotime($storeOpeningHours[0]);
            }
            if ($storeOpeningHours[2] != 'closed') {
                return strtotime($storeOpeningHours[2]);
            }
            throw new Exception("Store is closed on this day!");
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get minimum order for the restaurant
     * 
     * @param Int $restaurantId
     * @return Array
     */
    public function getMinOrder($addressId, $restaurantId, $orderType)
    {
        try {
            $customerAddress = CustomerAddress::select(
                'name',
                'phone_number',
                'address_register',
                'city_register',
                'postcode_register'
            )->where('id', $addressId)->firstOrFail();
            $data = array_merge([], $customerAddress->toArray());
            $data['minOrder'] = 0;
            $data['is_delivery_available'] = true;
            session()->put('delivery_discount_percentage', true);

            $data['delivery_discount'] = session()->get('delivery_discount_percentage');

            $isDeliveryAvailable = DeliveryPostcode::where('postcode', $customerAddress->postcode_register)->where('city', $customerAddress->city_register)->where('restaurant_id', $restaurantId)->first();
            if (!$isDeliveryAvailable && $orderType == 'is_delivery') {
                $data['is_delivery_available'] = false;
            }
            if ($orderType == 'is_delivery' && $isDeliveryAvailable) {
                $data['minOrder'] = $isDeliveryAvailable->min_order;
            } else {
                $data['minOrder'] = Restaurant::where('id', $restaurantId)->first()->minimumorder;
            }
            return $data;
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
