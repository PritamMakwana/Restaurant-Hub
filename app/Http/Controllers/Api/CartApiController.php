<?php

namespace App\Http\Controllers\Api;

use Exception;
use Carbon\Carbon;
use App\Facades\Cart;
use App\Models\Carts;
use App\Models\Product;
use App\Models\CartItem;
use App\Models\GiftCard;
use App\Models\Wishlist;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\CartCurdTrait;
use App\Traits\CheckoutTrait;
use App\Services\CouponService;
use App\Traits\CartHelperTrait;
use App\Traits\CreateOrderTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\MinimumOrderForCODTrait;
use App\Models\UserGiftCard;

class CartApiController extends Controller
{
    use CheckoutTrait, CreateOrderTrait, CartHelperTrait, MinimumOrderForCODTrait, CartCurdTrait;

    private $cartIdentifier;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {

            return $next($request);
        });
    }


    /**
     * this function add items into the cart
     * 
     * @method POST api/restaurant/cart/add-to-cart
     * @param object $request
     * @param int $id
     * @param Empty String 
     * @return void
     */
    public function addToCart(Request $request)
    {
        try {
            if ($request->cartIdentifier != '') {
                $product = Product::where('id', $request->product_id)->first();
                $cartsRestaurant = Carts::where('cart_token', $request->cartIdentifier)->first();
                $cartItem = CartItem::where('carts_id', $cartsRestaurant->id)->first();
                if ($cartItem) {
                    if ($product->restaurant_id != $cartItem->restaurant_id) {
                        $return = ['data' => null, 'type' => 'error', 'errorMessage' => 'You can add items to your cart from only one restaurant at a time.'];
                        return responseMessage($return);
                    }
                }
            }

            $attribute = [
                'size' => $request->size,
                'saus' => $request->saus,
            ];

            $cart = Cart::addToCart($request->product_id, $attribute, $request->cartIdentifier, $request->quantity, $request->customer_id);

            $response = [
                'status' => 'success',
                'returnCartToken' => $cart['token'],
                'subtotal' => $cart['cart']->sub_total,
                'grandtotal' => $cart['cart']->grand_total,
                'message' => trans('msg.add_cart_success'),
            ];

            $return = ['data' => $response, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * this function manages the cart
     * @param object $product
     * @param object $request
     * @param int $id
     * @return void
     */
    public function addProductTocart($product, $request, $productId)
    {
        try {

            if ($product->discount_price == null) {

                $cartItem = [
                    'id' => $productId,
                    'rowId' => bin2hex(random_bytes(18)),
                    'name' => $request->product_name,
                    'qty' => $request->quantity,
                    'price' => getProductPrice($product),
                    'kitchen' => $product->product_code,
                    'weight' => '1',
                    'image' => $product->product_thambnail,
                    'size' => $request->size,
                    'saus' => $request->saus,

                ];

                return $cartItem;
            } else {

                $cartItem = [
                    'id' => $productId,
                    'rowId' => bin2hex(random_bytes(18)),
                    'name' => $request->product_name,
                    'qty' => $request->quantity,
                    'price' => getProductPrice($product),
                    'kitchen' => $product->product_code,
                    'weight' => '1',
                    'image' => $product->product_thambnail,
                    'size' => $request->size,
                    'saus' => $request->saus,

                ];

                return $cartItem;
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function returns the carts data
     * @method api/restaurant/cart/get-cart
     */

    public function getCartProduct()
    {

        try {

            $cartIdentifier = request()->input('cartToken');
            $user = null;
            $carts = "";

            if ($cartIdentifier) {
                $carts = $this->getCarts($cartIdentifier);
            } else {
                if (auth()->guard('api')->check()) {
                    $user = auth()->guard('api')->user();
                }

                if (!$cartIdentifier && isset($user)) {
                    $carts = $this->getCarts($user);
                } else {
                    $carts = $this->getCarts(null);
                }
            }
            $return = ['data' => $carts, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }



    /**
     * This function used to remove single cart item from mini cart and cart product
     *
     * @method POST api/restaurant/cart/remove-cart
     * @param object $request
     * 
     */

    public function removeCartProduct(Request $request)
    {
        try {

            $cartToken = $request->cartToken;
            $rowId = $request->rowId;

            $cart = Carts::where('cart_token', $cartToken)->first();
            $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();

            if ($cart != null && $cartItem != null) {
                $this->removeCart($cartToken, $rowId);
            } else {
                $return = ['data' => 'invalid inputs', 'type' => 'error'];
                return responseMessage($return);
            }
            $return = ['data' => 'Product Remove from Cart', 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    } // End Method



    /**
     * Increment the Cart Item
     * 
     * @method post apo/restaurant/cart/cart-increment
     * @param String $cartToken
     * @param String $rowId
     * @return JSON
     */

    public function cartIncrement(Request $request)
    {
        try {
            $cartToken = $request->cartToken;
            $rowId = $request->rowId;

            $cart = Carts::where('cart_token', $cartToken)->first();
            $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();

            if ($cart != null && $cartItem != null) {
                $this->cartsIncrement($cartToken, $rowId);
            } else {
                $return = ['data' => 'invalid inputs', 'type' => 'error'];
                return responseMessage($return);
            }

            $return = ['data' => 'Item Increment', 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * Decrement the Cart Item
     * @method post api/restaurant/cart/cart-decrement
     * @param String $cartToken
     * @param String $rowId
     * @return JSON
     */

    public function cartDecrement(Request $request)
    {

        try {
            $cartToken = $request->cartToken;
            $rowId = $request->rowId;

            $cart = Carts::where('cart_token', $cartToken)->first();
            $cartItem = $cart->cartItems()->where('rowId', $rowId)->first();

            if ($cart != null && $cartItem != null) {
                $this->cartsDecrement($cartToken, $rowId);
            } else {
                $return = ['data' => 'invalid inputs', 'type' => 'error'];
                return responseMessage($return);
            }

            $return = ['data' => 'Item Decrement', 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }




    /////////////////// Mini Cart Section ///////////////////////////////


    public function AddMiniCart()
    {
        Cart::instance('cart')->store($this->cartIdentifier);
        return response()->json(array(
            'carts' => Cart::content(),
            'cartQty' => Cart::count(),
            'cartSubtotal' => Cart::subtotal(),
            'discountApplied' => getCartDiscountValue(),
            'cartTotal' => getCartGrandTotalValue(),
            'orderTypeDiscount' => (session('order_type_discount')) ? session()->get('order_type_discount') : null,
            'cartTax' => Cart::tax(),
        ));
    } // End Method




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
                return response()->json(['success' => 'Successfully added']);
            } else {
                return response()->json(['error' => 'This product has alreay on your Wishlist']);
            }
        } else {
            return response()->json(['error' => 'At first login your account']);
        }
    } // End Method


    /**
     * This function is used to apply the Cart Coupon
     * @method POST api/checkout/apply-cart-coupon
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

            $couponStatus = new CouponService($request->coupon_code, $request->restaurant_id);
            $validCouponDiscount = $couponStatus->validateCoupon();
            $applyCoupon = $couponStatus->applyCoupon($request->cartToken);

            $cart = Carts::with('cartItems')->where('cart_token', $request->cartToken)->first();

            $discountTitle = "";
            if ($cart->discount_type == "delivery") {
                $discountTitle = "Delivery Discount";
            } else {
                $discountTitle = "Take Away Discount";
            }

            $distance = $cart->delivery_charges;
            $discount = $cart->discount_amount;
            $amount =  $cart->delivery_charges + $cart->sub_total -  $cart->gift_card_amount - $cart->discount_amount - $cart->sub_total * $applyCoupon / 100;
            $discountApplied = $cart->sub_total * $applyCoupon / 100;

            if ($validCouponDiscount) {
                $data = [
                    'success' => true,
                    'discount_type' => $discountTitle,
                    'discount' => $discount,
                    'delivery_charges' => $distance,
                    'discountApplied' => $discountApplied,
                    'gift_card_number' => $cart->gift_card_number,
                    'gift_card_amount' => $cart->gift_card_amount,
                    'amount' => $amount,
                    'message' => "Coupon Applied Successfully"
                ];

                $return = ['data' => $data, 'type' => 'success'];
                return responseMessage($return);
            }
        } catch (Exception $e) {

            return response()->json(['data' => [], 'type' => 'success', 'success' => false, 'message' => $e->getMessage()], 200);
        }
    }

    /**
     * Get the the address information of the user 
     * @method get api/checkout/get-address-details
     * @return JSON
     */

    public function getAddressDetails()
    {
        try {
            $user = Auth::user();

            $defaultAddress = $this->getDefaultAddress();
            $defaultAddress['email'] = $user->email;

            $customerAddresses = $this->getAllCustomerAddresses();
            foreach ($customerAddresses as $address) {
                $address['email'] = $user->email;
            }

            $data = ['defaultAddress' => $defaultAddress, 'customerAddresses' => $customerAddresses];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * Get the the address information of the user 
     * @method get api/checkout/apply-gift-card
     * @return JSON
     */

    public function applyGiftCard(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required',
            'gift_card_number' => 'required',
            'cartToken' => 'required',
        ]);

        $giftCard = GiftCard::where('gift_card_number', $request->gift_card_number)->first();
        $cart  = Carts::where('cart_token', $request->cartToken)->first();
        if (!$cart) {
            $data = [
                'type' => 'error',
                'grand_total' => 0,
                'message' => "Cart Not Found, Please Add some Item"
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        }
        if ($cart->gift_card_amount != NULL) {
            $data = [
                'type' => 'error',
                'grand_total' => $cart->grand_total,
                'message' => "Gift Card Already Applied",
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        }
        if (isset($giftCard) && $giftCard != null && $giftCard->amount != 0) {

            $userGiftCard = UserGiftCard::where('shared_user_id', Auth::user()->id)->where('gift_card_id', $giftCard->id)->first();
            $userGiftCardDiscount = $userGiftCard->amount;
            $newPrice = 0.00;
            $cart = Carts::with('cartItems')->where('cart_token', $request->cartToken)->first();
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

            if ($userGiftCardDiscount > $cart->sub_total) {
                $newPrice = 0.00;
            } else {
                $newPrice = $cart->delivery_charges + $cart->sub_total -  $cart->coupon_amount - $cart->discount_amount - $userGiftCardDiscount;
            }
            $data = [
                'success' => true,
                'discount_type' => $discountTitle,
                'discount' => $discount,
                'delivery_charges' => $distance,
                'discount_coupon' => $cart->coupon_amount,
                'gift_card_number' => $cart->gift_card_number,
                'gift_card_amount' => $cart->gift_card_amount,
                'amount' => $newPrice,
                'message' => "Gift Card Applied Successfully"
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } else {
            $data = [
                'type' => 'error',
                'grand_total' => $cart->grand_total,
                'message' => "Gift Card Not Found"
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        }
    }

    public function calculateDiscount(Request $request)
    {
        try {
            $restaurant = Restaurant::where('id', $request->restaurant_id)->first();
            $data = [
                'take_away_discount' => $restaurant->takeaway_discount_percentage,
                'delivery_discount' => $restaurant->delivery_discount_percentage,
            ];
            $data = ['discount' => $data];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
