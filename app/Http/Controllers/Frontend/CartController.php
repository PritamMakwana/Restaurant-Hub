<?php

namespace App\Http\Controllers\Frontend;

use App\Models\CartItem;
use Exception;
use Carbon\Carbon;
use \Stripe\Stripe;
use App\Facades\Cart;
use App\Models\Carts;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\GiftCard;
use App\Models\Wishlist;
use App\Models\Restaurant;
use App\Models\UserGiftCard;
use Illuminate\Http\Request;
use App\Traits\CartCurdTrait;
use App\Traits\CheckoutTrait;
use App\Models\CustomerAddress;
use App\Services\CouponService;
use App\Traits\CartHelperTrait;
use App\Models\DeliveryPostcode;
use App\Traits\CreateOrderTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\MinimumOrderForCODTrait;
use Illuminate\Support\Facades\Session;
use App\Models\DeliveryChargeRestaurant;
use App\Models\DeliveryChargeRestaurantDistance;

class CartController extends Controller
{
    use CheckoutTrait, CreateOrderTrait, CartHelperTrait, MinimumOrderForCODTrait, CartCurdTrait;

    private $cartIdentifier;

    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_API_KEY', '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')); // your Stripe test api key
    }

    /**
     * this function add cart Items to the cart
     * 
     * @method POST /cart/data/store/ 
     * @param Request $request
     * @param String $productId
     * @param String $cartIdentifier
     * @return void
     */
    public function addToCart(Request $request, $productId)
    {
        try {
            if (Session::get('cart_token')) {
                $product = Product::where('id', $productId)->first();
                $cartsRestaurant = Carts::where('cart_token', Session::get('cart_token'))->first();
                $cartItems = CartItem::where('carts_id', $cartsRestaurant->id)->first();
                $cartItem = CartItem::where('carts_id', $cartsRestaurant->id)->first();
                if ($cartItem) {
                    if ($product->restaurant_id != $cartItems->restaurant_id) {
                        $response = [
                            'already' => true,
                            'message' => 'You can add items to your cart from only one restaurant at a time.',
                        ];
                        return response()->json($response);
                    }
                }
            }

            $attribute = [
                'size' => $request->size,
                'saus' => $request->saus,
            ];
            $cart = Cart::addToCart($productId, $attribute, $request->cart_token);

            Session::put('cart_token', $cart['token']);
            $response = [
                'status' => 'success',
                'token' => $cart['token'],
                'subtotal' => $cart['cart']->sub_total,
                'grandtotal' => $cart['cart']->grand_total,
                'message' => trans('msg.add_cart_success'),
            ];

            return response()->json($response);
        } catch (Exception $e) {
            $response = [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
            return response()->json($response);
        }
    }

    /**
     * this function manages the cart
     * @param object $product
     * @param object $request
     * @param String $productId
     * @return void
     */
    public function addProductTocart($product, $request, $productId)
    {
        try {

            if ($product->discount_price == null) {
                Cart::instance('cart')->add([
                    'id' => $productId,
                    'name' => $request->product_name,
                    'qty' => $request->quantity,
                    'price' => $this->getProductPrice($product),
                    'kitchen' => $product->product_code,
                    'weight' => '1',
                    'options' => [
                        'image' => $product->product_thambnail,
                        'size' => $request->size,
                        'saus' => $request->saus,
                    ],
                ]);
            } else {
                Cart::instance('cart')->add([
                    'id' => $productId,
                    'name' => $request->product_name,
                    'qty' => $request->quantity,
                    'price' => $this->getProductPrice($product),
                    'kitchen' => $product->product_code,
                    'weight' => '1',
                    'options' => [
                        'image' => $product->product_thambnail,
                        'size' => $request->size,
                        'saus' => $request->saus,
                    ],
                ]);
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function returns the pricet to be added to cart
     * If discount available, return discounted, else return normal price
     * @param Product $product
     */

    public function getProductPrice($product)
    {
        if ($product->discount_price != null) {
            return sprintf('%0.2f', $product->discount_price);
        } else {
            return sprintf('%0.2f', $product->selling_price);
        }
    }

    /////////////////// Mini Cart Section ///////////////////////////////

    public function AddMiniCart()
    {
        try {
            $cartToken = Cart::getCartToken() ?? Session::get('cart_token');
            $cart = Cart::getCart($cartToken);
            return response()->json(array(
                'carts' => $cart['cart']->cartItems,
                'cartQty' => $cart['cart']->items_quantity,
                'totalCart' => $cart['cart']->items_count,
                'cartSubtotal' =>  $cart['cart']->sub_total,
                'discountApplied' => getCartDiscountValue(),
                'orderTypeDiscount' => (session('order_type_discount')) ? session()->get('order_type_discount') : null,
                'cartTotal' => $cart['cart']->grand_total,
                'cartTax' => $cart['cart']->cart_tax,
            ));
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This function used to remove single cart item from mini cart and cart product
     *
     * @method minicart/product-remove
     * @param String $productId
     * 
     */
    public function RemoveMiniCart($productId)
    {
        try {
            Cart::removeCartItem($productId);
            return response()->json(['success' => trans('msg.pro_remove')]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    //////////// Add to Wishlist Method ///////////////////////

    public function addToWishList(Request $request, $product_id)
    {
        if (Auth::check()) {
            $exists = Wishlist::where('user_id', Auth::id())->where('product_id', $product_id)->first();

            if (!$exists) {
                Wishlist::insert([
                    'user_id' => Auth::id(),
                    'product_id' => $product_id,
                    'created_at' => Carbon::now(),
                ]);
                return response()->json(['success' => trans('msg.prod_success')]);
            } else {
                return response()->json(['error' => trans('msg.prod_err_add')]);
            }
        } else {
            return response()->json(['error' => trans('msg.msg_login')]);
        }
    } // End Method

    /**
     * Return the Checkout Page
     * @method GET /checkout
     * @return Renderable
     */

    public function CheckoutCreate()
    {
        try {
            if (!Auth::guard('web')->check() && !Auth::guard('guest')->check()) {
                throw new Exception(trans('msg.log_checkout'));
            }
            if (Cart::subtotal() <= 0) {
                throw new Exception(trans('msg.msg_addcart'));
            }
            $restaurants = Restaurant::orderBy('id', 'asc');
            $carts = Cart::content();
            $cartQty = Cart::count();
            $cartTotal = Cart::subtotal();
            $restaurantDetails = $this->getCartItemsRestaurantDetails();
            $deliveryTimings = $this->getRestaurantDeliveryGap($restaurantDetails['restaurant_id']);
            $closedDays = $this->getRestaurantClosedDays($restaurantDetails['restaurant_id'], true);
            $codApplicable = $this->checkIfUserCanPlaceCOD($restaurantDetails['restaurant_id'], $restaurantDetails['seller_id']);
            $isDeliverable = $this->checkIfOrderDeliveryAvailableOnPostcode($restaurantDetails['restaurant_id'], $this->getDefaultAddress()->postcode_register);
            $deliverablePostCodes = $this->getDeliveryAvailablePostcode($restaurantDetails['restaurant_id']);
            $minimumOrderDetails = $this->checkMinimumOrderValue('is_delivery', $this->getDefaultAddress()->id);

            $storeOpen = $this->checkIfRestaurantOpen($restaurantDetails['restaurant_id']);
            $customerAddresses = $this->getAllCustomerAddresses();
            $storeTimings = $this->getStoreOpeningHours($restaurantDetails['restaurant_id']);
            $orderTime = $this->getOrderTime($restaurantDetails['restaurant_id']);
            $showOrderButton = $this->validateOrder('is_delivery', $this->getDefaultAddress()->id);
            $defaultAddress = $this->getDefaultAddress();
            $molliePaymentVialbale = $this->ifRestaurantMollieEnabled($restaurantDetails['restaurant_id']);
            $stripePaymentActive = Restaurant::where('id', $restaurantDetails['restaurant_id'])->where('stripe_connection', 'active')->first();


            $cartsFindRestaurantId = Carts::with('cartItems')->where('cart_token', Cart::getCartToken())->first();
            $restaurantDiscountFind = Restaurant::where('id', $cartsFindRestaurantId->cartItems->first()->restaurant_id)->first();

            $RestaurantDetails = Restaurant::where('id', $cartsFindRestaurantId->cartItems->first()->restaurant_id)->first();
            $MinimumOrderPrice = $RestaurantDetails->minimumorder;
            $isCoupon = Coupon::where('coupon_restaurant', $cartsFindRestaurantId->cartItems->first()->restaurant_id)->exists();
            //get the stripe Intent
            $intent = $this->stripeCheckOutIntent();

            if (session()->has('deliverySelect')) {
                session()->forget('deliverySelect');
                session(['deliverySelect' => false]);
            }

            return view('frontend.checkout.checkout_view', compact('closedDays', 'deliveryTimings', 'restaurants', 'carts', 'cartQty', 'cartTotal', 'isDeliverable', 'minimumOrderDetails', 'customerAddresses', 'restaurantDetails', 'storeOpen', 'storeTimings', 'orderTime', 'showOrderButton', 'defaultAddress', 'molliePaymentVialbale', 'codApplicable', 'deliverablePostCodes', 'stripePaymentActive', 'MinimumOrderPrice', 'intent', 'isCoupon'));
        } catch (Exception $e) {
            return redirect()->route('homepage')->with('error', $e->getMessage());
        }
    }


    public function stripeCheckOutIntent()
    {
        $amount = 100;
        $amount *= 100;
        $amount = (int) $amount;

        $payment_intent = \Stripe\PaymentIntent::create([
            'description' => 'Stripe Test Payment',
            'amount' => $amount,
            'currency' => 'INR',
            'description' => 'Payment From Codehunger',
            'payment_method_types' => ['card'],
        ]);
        $intent = $payment_intent->client_secret;

        return $intent;
    }

    /**
     * Handle the request to change the customer's address in the cart.
     *
     * @URL cart-change-customer-address
     * @method  POST
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function cartChangeCustomerAddress(Request $request)
    {
        try {
            $CustomerAddress = $request->address_id;
            $restaurantId = $request->resturant_id;

            $customerAddressFind = CustomerAddress::where('id', $CustomerAddress)->first();
            $restaurantAddressFind = Restaurant::where('id', $restaurantId)->first();

            if ($customerAddressFind->lat === null || $customerAddressFind->long === null || $restaurantAddressFind->latitude === null || $restaurantAddressFind->longitude === null) {
                $chargeDetails = 0;
            } else {

                $resturantLatLong = [
                    'lat' => $restaurantAddressFind->latitude,
                    'long' => $restaurantAddressFind->longitude,
                ];


                $customerLatLong = [
                    'lat' => $customerAddressFind->lat,
                    'long' => $customerAddressFind->long,
                ];

                $distance = (float) calculateDistance($resturantLatLong, $customerLatLong);

                $chargeDetails = 0;

                $deliveryChargeRestaurant = DeliveryChargeRestaurant::where("restaurant_id", $restaurantId)->first();
                if ($deliveryChargeRestaurant) {
                    $deliveryChargeRestaurantDistance = DeliveryChargeRestaurantDistance::where("delivery_charges_restaurant_id", $deliveryChargeRestaurant->id)->get();


                    foreach ($deliveryChargeRestaurantDistance as $charge) {
                        $from = (float) $charge->from;
                        $to = (float) $charge->to;

                        if ($distance >= $from && $distance <= $to) {
                            $chargeDetails = $charge->charge;
                            break;
                        }
                    }
                }
            }

            $deliverySelect = session('deliverySelect');

            $isDeliveryAvailable = DeliveryPostcode::where('postcode', $customerAddressFind->postcode_register)->where('city', $customerAddressFind->city_register)->where('restaurant_id', $restaurantId)->first();

            $cartsupdate = Carts::with('cartItems')->where('cart_token', Cart::getCartToken())->first();

            $discountAmount = 0;
            $discountTitle = "";
            $discountType = "";
            if ($deliverySelect == true) {
                $discountAmount = $restaurantAddressFind->delivery_discount_percentage;
                $discountTitle = "Delivery Discount";
                $discountType = "delivery";
            } else {
                $discountAmount = $restaurantAddressFind->takeaway_discount_percentage;
                $discountTitle = "Take Away Discount";
                $discountType = "take_away";
                $chargeDetails = 0;
            }
            $cartsupdate->delivery_charges =  $chargeDetails;
            $cartsupdate->discount_amount = $cartsupdate->sub_total * $discountAmount / 100;
            $cartsupdate->discount_type = $discountType;
            $cartsupdate->grand_total = $chargeDetails + $cartsupdate->sub_total - $cartsupdate->sub_total * $discountAmount / 100;
            $cartsupdate->save();

            $amount = $chargeDetails + $cartsupdate->sub_total - $cartsupdate->sub_total * $discountAmount / 100;

            if ($isDeliveryAvailable == null) {
                $isDeliveryAvailable = false;
            } else {
                $isDeliveryAvailable = $isDeliveryAvailable->min_order;
            }
            return response()->json(['isDeliveryAvailable' => $isDeliveryAvailable, 'distance' => $cartsupdate->delivery_charges, 'amount' => $amount, 'deliverySelect' => $deliverySelect, 'title' => $discountTitle, 'discount' => $cartsupdate->sub_total * $discountAmount / 100]);
        } catch (Exception $e) {
            dd($e);
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }

    /**
     * Handle the selection of delivery order type.
     *
     * This function sets a session variable 'deliverySelect' based on the action input from the request.
     * If the action input is 'clear', it sets 'deliverySelect' to false; otherwise, it sets it to true.
     * It then returns a JSON response indicating success.
     *
     * @param \Illuminate\Http\Request $request The incoming HTTP request instance.
     * @return \Illuminate\Http\JsonResponse A JSON response indicating the success of the operation.
     */
    public function orderTypeDeliverySelect(Request $request)
    {
        session(['deliverySelect' => false]);
        if ($request->input('action') === 'clear') {
            session(['deliverySelect' => false]);
        } else {
            session(['deliverySelect' => true]);
        }
        return response()->json(['success' => true]);
    }


    /**
     * This function is used to check the minimum value requirement by the Cart
     * @method POST /change-order-type/{type}
     * @param Request
     * @return JSON
     */
    public function minimumValueRequirement(Request $request)
    {
        try {
            $request->validate([
                'address_id' => 'required',
                'type' => 'required',
            ]);
            if ($request->type === 'is_takeaway') {

                session()->put('takeaway_discount_percentage', true);
                session()->forget('delivery_discount_percentage');

                session()->put('takeaway_discount_percentage', true);
                session()->forget('delivery_discount_percentage');
            } else {
                session()->put('delivery_discount_percentage', true);
                session()->forget('takeaway_discount_percentage');
            }
            $restaurantDetails = $this->getCartItemsRestaurantDetails();
            if (!$this->checkIfRestaurantOpen($restaurantDetails['restaurant_id'])) {
                return response()->json([
                    'success' => false,
                    'message' => trans('msg.store_close'),
                ]);
            }
            return response()->json($this->checkMinimumOrderValue($request->type, $request->address_id));
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    public function printOrder()
    {
        $data = session('pos_data');
        if (!$data) {
            return;
        }
        //It should me array to set the multiple Items
        $cartItems = json_decode($data['cartItems'], true);

        $restaurantDetails = [
            'restaurant_id' => $data['resturantId'],
        ];
        $order = [
            'payment_type' => $data['payment_type'],
            'id' => $data['orderId'],
        ];
        $customerAddress = [
            'name' => $data['customerName'],
            'address_register' => $data['customerAddress'],
            'city_register' => $data['customerCity'],
            'postcode_register' => $data['customerPostcode'],
            'phone_number' => $data['customerPhoneNumber'],
        ];
        $totalAmount = $data['cartItemTotal'];
        session()->forget('pos_data');
        echo $this->gcInitiate($cartItems, $totalAmount, $order, $customerAddress, $restaurantDetails, $data['lastOrderId']);
    }


    /**
     * This function is used to get the callback
     * @method POST /pos-callback/
     */

    public function posCallback(Request $request)
    {
        try {
            if ($request->m != 'OK') {
                return trans('msg.error_msg');
            }
            $order = Order::findOrFail($request->o);
            $order->update([
                'order_status' => 'order_processing',
                'delivery_date' => date('Y-m-d H:i:s', strtotime($request->dt)),
            ]);
            $order = Order::find($request->o);
            $this->sendPOSOrderNotification($order);
            return trans('msg.order_msg_update');
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * This function is used to process the Take Away Order
     * @method POST /takeaway-order
     * @param Request
     * @return Renderable
     */

    public function processTakeAwayOrder(Request $request)
    {
        try {
            $this->validateOrder('is_takeaway');
            $this->saveAllOrderDetails($request);
            Cart::destroy();
            if (auth()->guard('web')->check()) {
                return redirect()->route('user.orders.show');
            } else {
                return redirect()->route('homepage');
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * This function is used to apply the Cart Coupon
     * @method GET /apply-cart-coupon
     * @param Request
     * @return JSON
     */

    public function applyCoupon(Request $request)
    {
        try {
            $request->validate([
                'restaurant_id' => 'required',
                'coupon_code' => 'required',
            ]);
            $couponStatus = new CouponService($request->coupon_code, $request->restaurant_id, $this->cartIdentifier);
            $validCouponDiscount = $couponStatus->validateCoupon();
            $applyCoupon = $couponStatus->applyCoupon();

            $cart = Carts::with('cartItems')->where('cart_token', Cart::getCartToken())->first();

            $discountTitle = "";
            if ($cart->discount_type == "delivery") {
                $discountTitle = "Delivery Discount";
            } else {
                $discountTitle = "Take Away Discount";
            }

            $distance = $cart->delivery_charges;
            $discount = $cart->discount_amount;
            $amount =  $cart->delivery_charges + $cart->sub_total -  $cart->gift_card_amount - $cart->discount_amount - $cart->sub_total * $applyCoupon / 100;
            $discountCoupon = $cart->sub_total * $applyCoupon / 100;

            if ($validCouponDiscount) {
                return response()->json([
                    'success' => true,
                    'type' => $cart->discount_type,
                    'discountTitle' => $discountTitle,
                    'distance' => $distance,
                    'discountCoupon' => $discountCoupon,
                    'gift_card_amount' => $cart->gift_card_amount,
                    'discount' => $discount,
                    'amount' => $amount,
                    'couponDiscountPercent' => $validCouponDiscount,
                    'message' => trans('msg.coupon_applied')
                ]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Get the Order Time
     * @method POST /cart/get-delivery-timings
     * @param Request $request
     * @return JSON
     */

    public function getOrderTimings(Request $request)
    {
        try {
            $request->validate(['restaurant_id' => 'required|integer|exists:restaurants,id', 'date' => 'required']);
            $day = date('l', strtotime($request->date));
            $deliveryTimings = $this->getRestaurantDeliveryGap($request->restaurant_id, $day);
            return response()->json([
                'success' => true,
                'delivery_timings' => $deliveryTimings
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * Apply the gift card
     * @method POST /apply-gift-card
     * @param Request $request
     * @return JSON
     */
    public function applyGiftCard(Request $request)
    {
        try {
            $request->validate([
                'restaurant_id' => 'required',
                'gift_card_number' => 'required',
            ]);
            $giftCard = GiftCard::where('gift_card_number', $request->gift_card_number)->first();
            $userGiftCard = 0;
            $userGiftCardDiscount = 0;
            if ($giftCard != null) {
                $userGiftCard = UserGiftCard::where('shared_user_id', Auth::user()->id)->where('gift_card_id', $giftCard->id)->first();
                $userGiftCardDiscount = $userGiftCard->amount;
            }
            $newPrice = 0.00;
            $cart = Carts::with('cartItems')->where('cart_token', Cart::getCartToken())->first();
            $cart->gift_card_number = $request->gift_card_number;
            if ($userGiftCardDiscount > $cart->sub_total) {
                $cart->gift_card_amount =  $userGiftCardDiscount - $cart->sub_total;
            } else {
                $cart->gift_card_amount =  $userGiftCardDiscount;
            }
            $cart->save();

            $discountTitle = "";
            if ($cart->discount_type == "delivery") {
                $discountTitle = "Delivery Discount";
            } else {
                $discountTitle = "Take Away Discount";
            }
            $distance = $cart->delivery_charges;
            $discount = $cart->discount_amount;
            if (isset($userGiftCard) && $userGiftCard != null && $userGiftCardDiscount != 0) {
                if ($userGiftCardDiscount > $cart->sub_total) {
                    $newPrice = 0.00;
                } else {
                    $newPrice = $cart->delivery_charges + $cart->sub_total -  $cart->coupon_amount - $cart->discount_amount - $userGiftCardDiscount;
                }
                return response()->json([
                    'success' => true,
                    'discountTitle' => $discountTitle,
                    'discount' => $discount,
                    'gift_card_amount' => $userGiftCardDiscount,
                    'discountCoupon' => $cart->coupon_amount,
                    'distance' => $distance,
                    'amount' => $newPrice,
                    'message' => trans('msg.giftcard_applied')
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'discountTitle' => $discountTitle,
                    'discount' => $discount,
                    'gift_card_amount' => $userGiftCardDiscount,
                    'discountCoupon' => $cart->coupon_amount,
                    'distance' => $distance,
                    'amount' => $newPrice,
                    'message' => trans('msg.gift_notfound')
                ]);
            }
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
