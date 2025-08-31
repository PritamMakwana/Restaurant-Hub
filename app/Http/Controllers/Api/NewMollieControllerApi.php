<?php

namespace App\Http\Controllers\Api;

use App\Events\FCMNotificationEvents;
use App\Http\Controllers\Controller;

use Mollie\Laravel\Facades\Mollie;
use Illuminate\Http\Request;
use App\Models\Carts;
use App\Models\Rider;
use App\Traits\CreateOrderTrait;
use App\Traits\CartHelperTrait;
use Exception;

class NewMollieControllerApi extends Controller
{
    use CreateOrderTrait, CartHelperTrait;

    /**
     * This function is used to Prepare the Mollie Order
     * @method POST api/checkout/order/mollie-payment
     */
    public function preparePayment(Request $request)
    {
        try {
            $order = $this->saveAllOrderDetailsApi($request, $request->cartToken, true);
            $order->load('orderItems', 'restaurant');
            $cart = Carts::where('cart_token', $request->cartToken)->first();
            $cart->delete();

            $user = auth()->guard('api')->user();
            // send notification 
            event(new FCMNotificationEvents($user, "Restaurant.be Food Order", "Your Order Successful", ['order_number' => $order['order_number'], 'amount' => $order['amount']]));

            //send notification to the rider
            if(!$order->order_type == 'is_takeaway') {
                $riders = Rider::all();
                foreach ($riders as $rider) {
                    event(new FCMNotificationEvents($rider, "Restaurant.be Food Order", "Your have an order to deliver. Please Login and Check the order", ['order_number' => $order['order_number']]));
                }
            }

            $return = ['data' => $order, 'type' => 'success'];
            return responseMessage($return);

            // return redirect($payment, 303);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
