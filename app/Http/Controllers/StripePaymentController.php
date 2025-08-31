<?php

namespace App\Http\Controllers;

use Exception;
use \Stripe\Stripe;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\CartHelperTrait;
use App\Traits\CreateOrderTrait;
use App\Services\MolliePaymentService;
use App\Facades\Cart;
use App\Http\Requests\PaymentSuccessRequest;
use Illuminate\Support\Facades\Session;


class StripePaymentController extends Controller
{
    use CreateOrderTrait, CartHelperTrait;

    private $cartIdentifier;


    /**
     * __construct
     *
     * @return void
     */
    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET_API_KEY')); // your Stripe test api key
        $this->middleware(function ($request, $next) {
            return $next($request);
        });
    }


    /**
     * preparePayment
     *
     * @param  mixed $request
     * @return void
     */
    public function preparePayment(Request $request)
    {
        try {

            $order = $this->saveAllOrderDetails($request, true);
            $payment = (new MolliePaymentService($order))->prepareMolliePayment();
            return redirect($payment, 303);
        } catch (Exception $e) {
            echo ($e->getMessage());
        }
    }



    public function getPaymentIntent(Request $request)
    {   
        Stripe::setApiKey(env('STRIPE_SECRET_API_KEY'));
		$amount = $request->amount;
		$amount *= 100;
        $amount = (int) $amount;
        
        $payment_intent = \Stripe\PaymentIntent::create([
			'description' => 'Payment to RestaurantHub',
			'amount' => $amount,
			'currency' => 'EUR',
			'payment_method_types' => ['card'],
		]);
		$intent = $payment_intent->client_secret;

        return response()->json(['intent' => $intent ]);

    }

    public function checkout(Request $request)
    {  
        $order = $this->saveAllOrderDetails($request, true);

        Session::put("stripe_order_number", $order->order_number);

        try {
            $stripeOrder = Session::get('stripe_order_number');
            $order = Order::where('order_number', $stripeOrder)->first();

            if (!$order->orderBelongsToUser()) {
                throw new Exception("Invalid Request! Please Try Again!");
            }
            if (session()->get('current_order_number') == $stripeOrder) {
                $order->update([
                    'order_status' => 'order_placed'
                ]);
                session()->forget(['newPrice', 'couponDiscountPercent', 'discountApplied', 'appliedCouponCode', 'current_order_number']);
                Cart::destroy();
                Session::forget('stripe_order_number');
            }
            //Send E-Mails
            $this->sendOrderNotifications($order);
            $order->load('orderItems', 'restaurant');
            return view('frontend.payment.onlinepayment', compact('order'));
        } catch (Exception $e) {
            return redirect()->route('homepage')->with('error', $e->getMessage());
        }
    }


    /**
     * Page redirection after the successfull payment
     * @method GET /payment-success
     * @param PaymentSuccessRequest $request
     * @return Renderable
     */
    public function afterPayment(Request $request)
    {
        try {
            $order = $this->saveAllOrderDetails($request, true);
            if (!$order->orderBelongsToUser()) {
                throw new Exception("Invalid Request! Please Try Again!");
            }
            $order->update([
                'order_status' => 'order_placed'
            ]);
            session()->forget(['newPrice', 'couponDiscountPercent', 'discountApplied', 'appliedCouponCode', 'current_order_number']);
            Cart::destroy();
            //Send E-Mails
            // $this->sendOrderNotifications($order);
            $order->load('orderItems', 'restaurant');
            return view('frontend.payment.onlinepayment', compact('order'));
        } catch (Exception $e) {
            return redirect()->route('homepage')->with('error', $e->getMessage());
        }
    }

    /**
     * This function show manage mollie page
     * @method GET admin/manage-mollie
     * @return Renderable
     */
    public function manageStripe()
    {

        $restaurants = Restaurant::all();
        return view('backend.stripe.stripe-list', compact('restaurants'));
    }

    /**
     * This function update the mollie connection
     * @method POST update-mollie-connection 
     * @return Renderable
     */
    public function updateStripeConnection(Request $request)
    {
        $restaurantId = $request->input('restaurantId');
        $stripeConnection = $request->input('stripeConnection');

        try {
            $restaurant = Restaurant::find($restaurantId);
            if (!$restaurant) {
                return response()->json(['error' => 'Restaurant not found'], 404);
            }

            $restaurant->update(['stripe_connection' => $stripeConnection]);

            return response()->json(['message' => 'Stripe connection updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating mollie connection'], 500);
        }
    }


}