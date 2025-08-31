<?php

namespace App\Services;

use Exception;
use App\Facades\Cart;
use App\Models\Carts;
use App\Models\Coupon;
use App\Http\Controllers\Controller;

class CouponService extends Controller
{
    /*
    |
    |
    |
    | This class is used to process the coupon apply or remove request
    | It validates the coupon as well as the validity of coupon
    | If everything is right, discount is applied on the Cart
    |
    |
    |
    */

    private $couponCode;
    private $restaurantId;
    private $coupon;


    /**
     * Set received values to variables
     */

    public function __construct($couponCode, $restaurantId)
    {
        $this->couponCode = $couponCode;
        $this->restaurantId = $restaurantId;
    }

    /**
     * This function is used to validate the coupon
     * @return Int
     */

    public function validateCoupon()
    {
        try {
            $coupon = Coupon::where('coupon_code', $this->couponCode)->first();
            if (!$coupon || $coupon->coupon_status != '1') {
                throw new Exception("Coupon Not Found! Please Enter Valid Coupon");
            }
            $this->coupon = $coupon;
            return $this->validateCouponRestaurant()
                ->validateCouponValidity()
                ->validCouponUseLimit();
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to validate the coupon type
     * It checks if the coupon is related to the particular restaurant or the All Restaurants
     * @return Boolean
     */

    public function validateCouponRestaurant()
    {
        try {
            if ($this->coupon->coupon_restaurant === 'all') {
                return $this;
            }
            if ($this->coupon->coupon_restaurant === $this->restaurantId) {
                return $this;
            }
            throw new Exception("Invalid Restaurant Coupon Code!");
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to validate the coupon validity
     * If coupon validity time is expired, it throws exception
     */

    public function validateCouponValidity()
    {
        try {
            $validity = strtotime($this->coupon->coupon_validity);
            if ($validity > time()) {
                return $this;
            }
            throw new Exception("Coupon Code is Expired!");
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to check if total uses count exceeds the allowed
     */

    public function validCouponUseLimit()
    {
        try {
            if ($this->coupon->total_uses < $this->coupon->uses_limit) {
                return $this;
            }
            throw new Exception("Coupon Code Limit Exceed!");
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }


    /**
     * This function is used to apply the coupon
     */

    public function applyCoupon($token = null)
    {
        try {
            if($token == null){
                $token = Cart::getCartToken();
            }
            $cart = Carts::where('cart_token', $token)->where('coupon_code', $this->couponCode)->first();
            if($cart){
                throw new Exception("You are Coupon Code already used");
            }
            $totalUses = $this->coupon->total_uses + 1;
            $this->coupon->update(['total_uses' => $totalUses]);
            $cartsupdate = Carts::where('cart_token', $token)->first();
            $cartsupdate->coupon_code = $this->couponCode;
            $cartsupdate->coupon_amount = $cartsupdate->sub_total * $this->coupon->percent_off/ 100;
            $cartsupdate->grand_total = $cartsupdate->sub_total - $cartsupdate->discount_amount + $cartsupdate->delivery_charges - $cartsupdate->sub_total * $this->coupon->percent_off/ 100 ;
            $cartsupdate->save();

            return $this->coupon->percent_off;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
