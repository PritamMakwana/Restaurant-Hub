<?php

namespace App\Http\Controllers\Frontend;

use Exception;
use App\Facades\Cart;
use App\Models\Rider;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\CheckoutTrait;

use App\Traits\CartHelperTrait;
use App\Traits\CreateOrderTrait;
use App\Http\Controllers\Controller;
use App\Events\FCMNotificationEvents;

class CodController extends Controller
{

    use CreateOrderTrait, CheckoutTrait, CartHelperTrait;

    private $cartIdentifier;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            return $next($request);
        });
    }


    /**
     * This function is used to Prepare the COD Order
     * @method POST /
     */
    public function prepareCodOrder(Request $request)
    {
        try {
            $order = $this->saveAllOrderDetails($request);
            $order->load('orderItems', 'restaurant');
            session()->forget(['newPrice', 'couponDiscountPercent', 'discountApplied', 'appliedCouponCode', 'current_order_number']);

            // If the receipt printer set yes then generate receipt print  
            $cartsArray = Cart::content()->toArray();
            $key = array_key_first($cartsArray);
            $getResturantId = Product::where('id', $cartsArray[$key]['id'])->pluck('restaurant_id')->first();
            $sellerId = Restaurant::where('id', $getResturantId)->pluck('seller_id')->first();

            if (getConfig('receipt_printed_' . $sellerId) == 'yes') {
                $order->update([
                    'order_status' => 'order_processing',
                ]);
                $this->generateReceipt($sellerId);
            }
            //send notification to the rider
            if($request->opt_order == 'is_delivery') {
                $riders = Rider::all();
                foreach ($riders as $rider) {
                    if(isset($rider->riderWallet) && $rider->riderWallet->balance >= $order->original_amount) {
                        event(new FCMNotificationEvents($rider, "Restaurant.be Food Order", "Your have an order to deliver. Please Login and Check the order", ['order_number' => $order['order_number']]));
                    }
                   
                }
            }
            

            Cart::destroy();
            //Send E-Mails
            $this->sendOrderNotifications($order);

            return view('frontend.payment.onlinepayment', compact('order'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}