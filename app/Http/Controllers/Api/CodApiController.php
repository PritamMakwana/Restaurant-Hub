<?php

namespace App\Http\Controllers\Api;

use App\Events\FCMNotificationEvents;
use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Carts;
use App\Models\Rider;
use App\Traits\CartHelperTrait;
use App\Traits\CheckoutTrait;
use App\Traits\CreateOrderTrait;


use Exception;
use Illuminate\Http\Request;

class CodApiController extends Controller
{

    use CreateOrderTrait, CheckoutTrait, CartHelperTrait;


    /**
     * This function is used to Prepare the COD Order
     * @method POST / api/checkout/order/cod-payment
     */
    public function prepareCodOrder(Request $request)
    {
        try {
            $this->validateRequestInputs($request);
            // $ifOrderValid = $this->validateOrder('is_delivery', $request->customer_address, $request->cartToken);
            // if ($ifOrderValid['success'] != true) {
            //     return $ifOrderValid;
            // }
            $order = $this->saveAllOrderDetailsApi($request, $request->cartToken);

            $order->load('orderItems', 'restaurant');
            session()->forget(['newPrice', 'couponDiscountPercent', 'discountApplied', 'appliedCouponCode', 'current_order_number']);


            $user = auth()->guard('api')->user();

            // send notification 
            event(new FCMNotificationEvents($user, "Restaurant.be Food Order", "Your Order Successful", ['order_number' => $order['order_number'], 'amount' => $order['amount']]));

            //send notification to the rider
            if (!$request->opt_order == 'is_takeaway') {
                $riders = Rider::all();
                foreach ($riders as $rider) {
                    event(new FCMNotificationEvents($rider, "Restaurant.be Food Order", "Your have an order to deliver. Please Login and Check the order", ['order_number' => $order['order_number']]));
                }
            }


            $cart = Carts::where('cart_token', $request->cartToken)->first();
            CartItem::where('carts_id', $cart->id)->delete();
            $cart->delete();
            //Send E-Mails
            // $this->sendOrderNotifications($order);

            $return = ['data' => $order, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
