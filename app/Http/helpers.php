<?php

use App\Models\Role;
use App\Models\Carts;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\Restaurant;
use App\Models\Configuration;
use App\Models\RolePermission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Facades\Cart;

function displayOrderStatus($status)
{
    switch ($status) {
        case "payment_pending":
            return 'Payment Pending';
            break;
        case "order_placed":
            return 'Order Placed';
            break;
        case "order_processing":
            return 'Order Processing';
            break;
        case "order_out_for_delivery":
            return "Out For Delivery";
            break;
        case "order_ready_for_pickup":
            return "Ready For Pickup";
            break;
        case "order_delivered":
            return "Delivered";
            break;
        case "order_picked_up":
            return "Order Picked Up";
            break;
        case "order_cancelled_by_seller":
            return "Order Cancelled By Seller";
            break;
        case "order_cancelled_by_admin":
            return "Order Cancelled By Admin";
            break;
    }
}

function getOrderStatusWithHtml($status)
{
    $orangeLabel = ['order_placed', 'order_processing', 'order_out_for_delivery', 'order_ready_for_pickup'];
    $greenLabel = ['order_delivered', 'order_picked_up'];
    $redLabel = ['order_cancelled_by_seller', 'order_cancelled_by_admin'];
    if (in_array($status, $orangeLabel)) {
        return '<i class="pending">' . displayOrderStatus($status) . '</i>';
    }
    if (in_array($status, $greenLabel)) {
        return '<i class="approved">' . displayOrderStatus($status) . '</i>';
    }
    if (in_array($status, $redLabel)) {
        return '<i class="cancel">' . displayOrderStatus($status) . '</i>';
    }
}

function displayOrderType($type)
{
    switch ($type) {
        case "is_delivery":
            return 'Is Delivery';
            break;
        case "is_takeaway":
            return 'Is Takeaway';
            break;
    }
}

function displayPaymentType($type)
{
    switch ($type) {
        case "cod":
            return 'Cash On Delivery';
            break;
        case "mp":
            return 'Mollie Payment';
            break;
        case "sp":
            return 'Stripe Payment';
            break;
        case "bc":
            return 'Debit/Credit Card';
            break;
        case "cp":
            return 'Bank Contact / Credit Card Payment';
            break;
    }
}

/***
 * ==============================================================
 *                    API HELPERS
 * ==============================================================
 */

/**
 * return the error message
 * @param mixed $e
 * @return response
 */
function errorMessage($e)
{
    $data = [
        'type' => 'error',
        'message' => $e->getMessage() . ' ' . 'at line number' . ' ' . $e->getline() . ' ' . 'in file name' . ' ' . $e->getFile(),
        'data' => ''
    ];
    return response()->json($data, 200);
}

/**
 * This function is used to get the configuration value from the database
 */

function getConfig($key)
{
    try {
        $configuration = \App\Models\Configuration::where('key', $key)->value('value');
        if (!$configuration) {
            return false;
        }
        return $configuration;
    } catch (Exception $e) {
        return false;
    }
}
/**
 * This function is used to save the image in desired location
 */

function saveImage($image, $location)
{
    File::ensureDirectoryExists(public_path($location));
    $imageName = bin2hex(random_bytes(5)) . time() . '.' . $image->extension();
    $image->move(public_path($location), $imageName);
    $url = url($location . '/' . $imageName);
    return $url;
}

/**
 * This function is used to get the Restaurant Details from the Cart website
 * @return Array
 */

function getCartItemsRestaurantDetails($cartToken = null)
{
    if ($cartToken != null) {
        $cartsArray = Carts::where('cart_token', $cartToken)->first();
        if (count($cartsArray) <= 0) {
            return false;
        }
        $restaurantId = $cartsArray->cartItems()->pluck('restaurant_id')->first();
        return $restaurantId;
    }
    $cartsArray = Cart::content()->toArray();
    if (count($cartsArray) <= 0) {
        return false;
    }
    $key = array_key_first($cartsArray);
    $productDetail = Product::where('id', $cartsArray[$key]['id'])->first();
    if ($productDetail) {
        return $productDetail['restaurant_id'];
    }
    return false;
}


/**
 * This function is used to get the Restaurant Details from the Cart api
 * @return Array
 */

function getCartRestaurantDetails($cartId)
{
    $productId = CartItem::where('carts_id', $cartId)->value('product_id');

    if (!$productId) {
        return false;
    }

    $productDetail = Product::find($productId);

    if ($productDetail) {
        return $productDetail->restaurant_id;
    }

    return false;
}

/**
 * This function returns the price to be added to cart
 * If discount available, return discounted, else return normal price
 * @param Product $product
 */

function getProductPrice($product)
{
    if ($product->discount_price != null) {
        return sprintf('%0.2f', $product->discount_price);
    } else {
        return sprintf('%0.2f', $product->selling_price);
    }
}


/**
 * Get the cart tax value
 * 
 * @return double
 */
function getTax($productId, $quantity)
{

    $product = Product::find($productId);
    if (!$product) {
        return 0;
    }
    if (!$product->tax || $product->tax == 0) {

        $tax = 0;
        return $tax;
    }
    $price = $product->discount_price ?? $product->selling_price;
    $tax = ($price * $product->tax / 100) * $quantity;

    return $tax;
}

/**
 * Get the cart subtotal total value
 * 
 * @return double
 */
function calculateSubtotal($productId, $quantity)
{
    $product = Product::find($productId);
    if (!$product) {
        return 0;
    }

    $price = $product->discount_price ?? $product->selling_price;
    $subTotal = $price * $quantity;

    return $subTotal;
}

/**
 * Get the cart total value
 * It includes discount etc for website
 */

function getCartGrandTotalValue($cartToken = null, $shippingMethod = 'delivery')
{

    $value = 0;

    $restaurantId = getCartItemsRestaurantDetails($cartToken);

    if (!$restaurantId) {
        return $value;
    }
    $restaurant = Restaurant::where('id', getCartItemsRestaurantDetails($cartToken))->first();
    if (session('couponDiscountPercent')) {
        $value = round(Cart::subtotal() * ((100 - session('couponDiscountPercent')) / 100), 2);
    } else {
        $value = Cart::subtotal();
    }
    // Set Deliver and Takeaway Discount Percent
    if ($shippingMethod == 'delivery' && !(session('takeaway_discount_percentage'))) {
        $config = $restaurant['delivery_discount_percentage'];
        if($config == null) {
            session()->forget('order_type_discount');
        }
        if ($config && $config != null) {
            session()->put('order_type_discount', [
                'title' => 'Delivery Discount',
                'value' => round($value - (round($value * ((100 - $config) / 100), 2)), 2),
                'discount_percentage' => $restaurant['delivery_discount_percentage']
            ]);
            $value = round($value * ((100 - $config) / 100), 2);
        }
    } elseif (session('takeaway_discount_percentage')) {
        $config = $restaurant['takeaway_discount_percentage'];
        if ($config) {
            session()->put('order_type_discount', [
                'title' => 'Takeaway Discount',
                'value' => round($value - (round($value * ((100 - $config) / 100), 2)), 2),
                'discount_percentage' => $restaurant['takeaway_discount_percentage']
            ]);
            $value = round($value * ((100 - $config) / 100), 2);
        }
    } else {
        session()->forget('order_type_discount');
    }
    return $value;
}



/**
 * Get the cart total value
 * It includes discount etc for api
 */

function getCartGrandTotal($cartToken, $shippingMethod = 'delivery')
{
    $value = 0;
    $cart = Carts::where('cart_token', $cartToken)->first();

    $restaurantId = getCartRestaurantDetails($cart->id);
    if (!$restaurantId) {
        return $value;
    }
    $restaurant = Restaurant::where('id', $restaurantId)->first();
    $subTotal = $cart->cartItems->sum('sub_total');
    // $subTax = $cart->cartItems->sum('tax');
    // $cartTotal = $subTotal + $subTax;

    if (session('couponDiscountPercent')) {
        $value = round($subTotal * ((100 - session('couponDiscountPercent')) / 100), 2);
        $discountAmount = $subTotal - $value;
        $cart->coupon_code = session('appliedCouponCode');
        $cart->discount_amount = $discountAmount;
        $cart->grand_total = $value;
        $cart->save();
    } else {
        $value = $subTotal;
    }
    // Set Deliver and Takeaway Discount Percent
    if ($shippingMethod == 'delivery' && !(session('takeaway_discount_percentage'))) {
        $config = $restaurant['delivery_discount_percentage'];
        if ($config && $config != null) {
            session()->put('order_type_discount', [
                'title' => 'Delivery Discount',
                'value' => round($value - (round($value * ((100 - $config) / 100), 2)), 2)
            ]);
            $value = round($value * ((100 - $config) / 100), 2);
        }
    } elseif (session('takeaway_discount_percentage')) {
        $config = $restaurant['takeaway_discount_percentage'];
        if ($config) {
            session()->put('order_type_discount', [
                'title' => 'Takeaway Discount',
                'value' => round($value - (round($value * ((100 - $config) / 100), 2)), 2)
            ]);
            $value = round($value * ((100 - $config) / 100), 2);
        }
    } else {
        session()->forget('order_type_discount');
    }
    return $value;
}

/**
 * Get the cart sub total value for api
 
 */
function getCartSubTotal($cartToken)
{
    $cart = Carts::where('cart_token', $cartToken)->first();
    $cartSubtotal = $cart->sub_total;
    return (float) $cartSubtotal;
}

/**
 * Get discount applied if set for api
 */

function getCartDiscountValueApi($cartToken, $productId, $quantity)
{
    if (session('couponDiscountPercent')) {

        if ($cartToken) {

            $cartSubtotal = Carts::where('cart_token', $cartToken)->select('sub_total')->first();
        } else {
            $cartSubtotal = calculateSubtotal($productId, $quantity);
        }
        return $cartSubtotal - round($cartSubtotal * ((100 - session('couponDiscountPercent')) / 100), 2);
    }
    return 0;
}


/**
 * Get discount applied if set for website
 */

function getCartDiscountValue()
{
    if (session('couponDiscountPercent')) {
        return Cart::subtotal() - round(Cart::subtotal() * ((100 - session('couponDiscountPercent')) / 100), 2);
    }
    return 0;
}

/**
 * Get discount applied if set
 */

function getOrderTypeDiscountValue()
{
    if (session('order_type_discount')) {
        $discount = session()->get('order_type_discount');
        return $discount['value'];
    }
    return 0;
}


/**
 * this function is used to change the order_status string
 */

function getOrderStatusDisplayName($status)
{
    $statusMappings = [
        'payment_pending' => 'Payment Pending',
        'order_placed' => 'Order Placed',
        'order_processing' => 'Order Processing',
        'order_out_for_delivery' => 'Order Out for Delivery',
        'order_ready_for_pickup' => 'Order Ready for Pickup',
        'order_delivered' => 'Order Delivered',
        'order_picked_up' => 'Order Picked Up',
        'order_cancelled_by_seller' => 'Order Cancelled by Seller',
        'order_cancelled_by_admin' => 'Order Cancelled by Admin',
    ];

    return $statusMappings[$status] ?? 'Unknown Status';
}

// this function returns bulk of statuses 
function getStatuses()
{
    $statuses = [
        'order_placed',
        'order_processing',
        'order_out_for_delivery',
        'order_ready_for_pickup',
        'order_delivered',
        'order_picked_up',
        'order_cancelled_by_seller',
        'order_cancelled_by_admin'
    ];
    return $statuses;
}



/**
 * return the response as per the request behaviour
 * @param array $params
 * @return  json message
 */
function responseMessage(array $params = [])
{

    $validationMessage = [];
    $errorMessage = '';
    $success = true;
    if (array_key_exists('validationMessage', $params) && !empty($params['validationMessage'])) {
        $validationMessage = $params['validationMessage'];
        $success = false;
    }

    if (array_key_exists('errorMessage', $params) && !empty($params['errorMessage'])) {
        $errorMessage = $params['errorMessage'];
        $success = false;
    }
    if (array_key_exists('othersError', $params) && !empty($params['othersError'])) {
        $errorMessage = $params['othersError'];
        $success = false;
    }

    switch ($params['type']) {
        case 'success':
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $validationMessage, 'errorMessage' => $errorMessage], 'status' => $success], 200);
            break;

        case 'error':
            $err = collect();
            if (isset($validationMessage) && is_object($validationMessage) && !empty($validationMessage->messages())) {
                foreach ($validationMessage->messages() as $key => $validationMsg) {
                    foreach ($validationMsg as $msg) {
                        $err->push([$key => $msg]);
                    }
                }
            }
            return response(['results' => $params['data'], 'errors' => ['validationMessage' => $err, 'errorMessage' => $errorMessage], 'status' => $success], 200);
            break;

        default:
            return "Please check given: {$params['type']} and {json_encode($params)}";
    }
}


/**
 * Generate error message detail
 * @param object $e
 * @return string
 */
function errorMessageDetail($e)
{
    return $e->getMessage() . ' ' . 'at line number' . ' ' . $e->getline() . ' ' . 'in file name' . ' ' . $e->getFile();
    \Log::info($e->getMessage() . ' ' . 'at line number' . ' ' . $e->getline() . ' ' . 'in file name' . ' ' . $e->getFile());
}

function checkAccess($route)
{
    //super admin all access
    $roleId = Auth::guard('admin')->user()->role_id;
    $userSlug = Role::whereIn('slug', ['super-admin', 'superadmin'])->first();

    if ($userSlug->id == $roleId) {
        return true;
    }

    if (is_array($route)) {
        $flag = false;
        foreach ($route as $singleRoute) {
            $roleId = Auth::guard('admin')->user()->role_id;
            if (
                RolePermission::where([
                    'role_id' => $roleId,
                    'route_name' => $singleRoute,
                ])->first()
            ) {
                $flag = true;
            }
            if ($flag) {
                break;
            }
        }
        return $flag;
    } else {
        $roleId = Auth::guard('admin')->user()->role_id;
        if (
            RolePermission::where([
                'role_id' => $roleId,
                'route_name' => $route,
            ])->first()
        ) {
            return true;
        }
    }
}


function calculateDistance($fromLatLong, $toLatLong)
{
    $latFrom = deg2rad($fromLatLong['lat']);
    $lonFrom = deg2rad($fromLatLong['long']);

    $latTo = deg2rad($toLatLong['lat']);
    $lonTo = deg2rad($toLatLong['long']);

    $latDelta = $latTo - $latFrom;
    $lonDelta = $lonTo - $lonFrom;

    $a = sin($latDelta / 2) * sin($latDelta / 2) +
        cos($latFrom) * cos($latTo) *
        sin($lonDelta / 2) * sin($lonDelta / 2);

    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    $distance = 6321 * $c;
    return number_format($distance, 2);
}
function getLatLong($address)
{
    $apiKey = env('GOOGLE_MAPS_API_KEY');
    $response = Http::get('https://maps.googleapis.com/maps/api/geocode/json', [
        'address' => $address,
        'key' => $apiKey,
    ]);
    $output = $response->json();

    if (isset($output['results']) && count($output['results']) > 0) {
        $lati = $output['results'][0]['geometry']['location']['lat'];
        $long = $output['results'][0]['geometry']['location']['lng'];
        return [$lati, $long];
    }

    return [null, null];
}
