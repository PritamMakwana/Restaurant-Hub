<?php

namespace App\Http\Controllers;

use App\Events\FCMNotificationEvents;
use App\Models\Openingshour;
use Illuminate\Support\Facades\Auth;
use Mollie\Laravel\Facades\Mollie;
use Illuminate\Http\Request;
use App\Facades\Cart;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\Order;
use App\Models\Rider;
use App\Services\MolliePaymentService;
use App\Traits\CreateOrderTrait;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\Traits\CartHelperTrait;

class MollieController extends Controller
{
    use CreateOrderTrait, CartHelperTrait;

    private $cartIdentifier;


    public function __construct()
    {
        Mollie::api()->setApiKey(env('MOLLIE_API_KEY', 'test_f8jrmG6eKvE4WnyPGcdgyTWvnV5zkf')); // your mollie test api key
        $this->middleware(function ($request, $next) {
            return $next($request);
        });
    }

    /**
     * Redirect the user to the Payment Gateway.
     *
     * @return Response
     */
    public function preparePayment(Request $request)
    {
        $order = $this->saveAllOrderDetails($request);
        $resturantId = Session::get('resturant_id');
        $openingHour = Openingshour::where('restaurant_id', $resturantId)->first();
        $filterAdminCommission =  str_replace(' ', '%', $openingHour->admin_commission);
        $filterDeliveryCommission =  str_replace(' ', '%', $openingHour->delivery_commission);

        if ($request->opt_order == 'is_delivery') {
            $commissionRate = (int)$filterAdminCommission + (int)$filterDeliveryCommission;
        } else {
            $commissionRate = (int)$filterAdminCommission;
        }

        $resturant = Restaurant::where('id', $resturantId)->first();
        $decodedMollieToken =  json_decode($resturant->sellers->mollie_token);
        $decodedResponse = $this->getMollieAccessToken($decodedMollieToken);
        $mollie = new \Mollie\Api\MollieApiClient();
        $mollie->setAccessToken($decodedResponse->access_token);
        $applicationFee = (session('couponDiscountPercent')) ? round(Cart::subtotal() * ((100 - session('couponDiscountPercent')) / 100), 2) * $commissionRate / 100 : Cart::subtotal() * $commissionRate / 100;
        $payment = $mollie->payments->create([
            "amount" => [
                "currency" => "EUR",
                "value" => (session('couponDiscountPercent')) ? round(Cart::subtotal() * ((100 - session('couponDiscountPercent')) / 100), 2) : Cart::subtotal(),
            ],
            "description" => "Payment From the resturant hub",
            "redirectUrl" => route('payment.success', 'o=' . $order['order_number']),
            'testmode' => true,
            'applicationFee' => [
                'amount' => [
                    'currency' => 'EUR',
                    'value' => sprintf('%0.2f', $applicationFee),
                ],
                'description' => 'Application fee is charged',
            ],
            'profileId' => $decodedMollieToken->profile_id,
        ]);
        // redirect customer to Mollie checkout page
        return redirect($payment->getCheckoutUrl(), 303);
    }

    /**
     * Page redirection after the successfull payment
     *
     * @return Response
     */
    public function paymentSuccess(Request $request)
    {
        if (!isset($request->o)) {
            return redirect()->route('homepage');
        }
        $mollie = new \Mollie\Api\MollieApiClient();
        $order = Order::where('order_number', $request->o)->first();
        
        if ($order->restaurant->mollie_connection == 'single_payment') {
            $mollie->setApiKey(env('MOLLIE_API_KEY'));

        } elseif ($order->restaurant->mollie_connection == 'mollie_connect') {
            $sellerMollieToken = (new MolliePaymentService($order))->getSellerMollieToken();
            $mollie->setAccessToken($sellerMollieToken['access_token']);
            // $mollie->setAccessToken(json_decode($order->restaurant->sellers->access_token)['']);
        }

       
        $payment = $mollie->payments->get($order->transaction_id);
        if ($payment->status == 'paid') {
            $order->update([
                'order_status' => 'order_placed'
            ]);
            $order->load('orderItems', 'restaurant');
            //send notification to the rider
            if (!$order->order_type == 'is_takeaway') {
                $riders = Rider::all();
                foreach ($riders as $rider) {
                    event(new FCMNotificationEvents($rider, "Restaurant.be Food Order", "Your have an order to deliver. Please Login and Check the order", ['order_number' => $order['order_number']]));
                }
            }
            Cart::destroy();
            if (getConfig('receipt_printed_' . $order->restaurant->sellers->id) == 'yes') {
                $order->update([
                    'order_status' => 'order_processing',
                ]);
                $this->generateReceipt($order->restaurant->sellers->id);
            }
            return view('frontend.payment.onlinepayment', compact('order'));
        } else {
            return redirect()->to('/');
        }
    }

    /**
     * Auth the mollie code and return to connect Page
     * @return \Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $sellerSerialized = json_encode($seller);

        $provider = new \Mollie\OAuth2\Client\Provider\Mollie([
            'clientId'     => env('MOLLIE_CLIENT_ID'),
            'clientSecret' => env('MOLLIE_CLIENT_SECRET'),
            'redirectUri'  => env('MOLLIE_REDIRECT_URI'),
        ]);

        $authorizationUrl = $provider->getAuthorizationUrl([
            // Optional, only use this if you want to ask for scopes the user previously denied.
            'approval_prompt' => 'force',

            // Optional, a list of scopes. Defaults to only 'organizations.read'.
            'scope' => [
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_ORGANIZATIONS_READ,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_PAYMENTS_READ,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_PAYMENTS_WRITE,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_REFUNDS_READ,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_REFUNDS_WRITE,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_CUSTOMERS_READ,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_CUSTOMERS_WRITE,
                \Mollie\OAuth2\Client\Provider\Mollie::SCOPE_PROFILES_WRITE
            ],
            'state' => $sellerSerialized,
        ]);

        // Get the state generated for you and store it to the session.
        $_SESSION['oauth2state'] = $provider->getState();

        return redirect($authorizationUrl);
    }

    /**
     * This function gets the mollie token and saves it to the database
     * @return Void
     * /get-mollie-token/
     */

    public function saveToken(Request $request)
    {
        try {
            $sellerSerialized = $request->input('state');
            $seller = json_decode($sellerSerialized);

            // $seller = Auth::guard('seller')->user();

            $resturant =  Restaurant::where('seller_id', $seller->id)->first();

            if (!$resturant) {
                throw new Exception('Create a restaurant first');
            }
            $ch = curl_init();
            $redirectUri = env('MOLLIE_REDIRECT_URI');
            $clientId     = env('MOLLIE_CLIENT_ID');
            $clientSecret = env('MOLLIE_CLIENT_SECRET');
            curl_setopt($ch, CURLOPT_URL, 'https://api.mollie.com/oauth2/tokens');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, "redirect_uri=$redirectUri&grant_type=authorization_code&code=$request->code");
            curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);

            $headers = array();
            $headers[] = 'Content-Type: application/x-www-form-urlencoded';
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            $result = curl_exec($ch);
            $decodedData = (object) json_decode($result);

            $token = $decodedData->access_token;

            $mollie = new \Mollie\Api\MollieApiClient();
            $mollie->setAccessToken($token);

            $profile = $mollie->profiles->create([
                "name" => "Resturant Hub",
                "website" => "https://restauranthub.be/product/restaurantpage/" . $resturant->id,
                "email" => $seller->email,
                "phone" => "+31208202070",
                "businessCategory" => "OTHER_MERCHANDISE",
                "mode" => env('MOLLIE_API_MODE'),
            ]);

            $responseData = [
                'profile_id' => $profile->id,
                'refresh_token' => $decodedData->refresh_token,
                'auth_code' => $request->code,
            ];
            $decodedResponseData = json_encode($responseData);
            $seller = Seller::where('id', $seller->id)->firstOrFail();
            $seller->mollie_token = $decodedResponseData;
            $seller->update();
            return redirect()->route('seller.mollie.index', ['seller_id' => $seller->id]);
        } catch (Exception $e) {
            return $e;
        }
    }

    /**
     * Revoke the mollie account
     * @method GET seller/mollie-revoke-account
     */
    public function revokeMollieAccount()
    {
        try {
            DB::beginTransaction();
            $sellerId = Auth::guard('seller')->user()->id;

            $seller = Seller::where('id', $sellerId)->firstOrFail();
            $decodedMollieToken =  json_decode($seller->mollie_token);
            $decodedResponse = $this->getMollieAccessToken($decodedMollieToken);
            $mollie = new \Mollie\Api\MollieApiClient();
            $mollie->setAccessToken($decodedResponse->access_token);
            $mollie->profiles->delete($decodedMollieToken->profile_id);
            $seller->update(['mollie_token' => null]);
            DB::commit();
            return redirect()->back();
        } catch (Exception $e) {
            DB::rollBack();
            return $e->getMessage();
        }
    }

    /**
     * This generate a new mollie token by using refresh token
     * @method GET seller/connect-mollie-revoke-account
     * @param object $decodedMollieToken
     * @return object
     */
    public function getMollieAccessToken($decodedMollieToken)
    {
        $clientId     = env('MOLLIE_CLIENT_ID');
        $clientSecret = env('MOLLIE_CLIENT_SECRET');
        // Generated by curl-to-PHP: http://incarnate.github.io/curl-to-php/
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://api.mollie.com/oauth2/tokens');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=refresh_token&refresh_token=$decodedMollieToken->refresh_token");
        curl_setopt($ch, CURLOPT_USERPWD, $clientId . ':' . $clientSecret);

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

        $result = curl_exec($ch);
        return  json_decode($result);
    }

    /**
     * This function show manage mollie page
     * @method GET admin/manage-mollie
     * @return Renderable
     */
    public function manageMollie()
    {

        $restaurants = Restaurant::all();
        return view('backend.mollie.mollie-list', compact('restaurants'));
    }

    /**
     * This function show manage mollie page for seller
     * @method GET seller/manage-mollie
     * @return Renderable
     */
    public function SellerManageMollie()
    {
        $sellerId = Auth::guard('seller')->user()->id;
        $restaurants = Restaurant::where('seller_id', $sellerId)->get();
        return view('seller.sellerdashboard.mollie-list', compact('restaurants'));
    }


    /**
     * This function update the mollie connection
     * @method POST update-mollie-connection 
     * @return Renderable
     */
    public function updateMollieConnection(Request $request)
    {
        $restaurantId = $request->input('restaurantId');
        $mollieConnection = $request->input('mollieConnection');

        try {
            $restaurant = Restaurant::find($restaurantId);
            if (!$restaurant) {
                return response()->json(['error' => 'Restaurant not found'], 404);
            }

            $restaurant->update(['mollie_connection' => $mollieConnection]);

            return response()->json(['message' => 'Mollie connection updated successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error updating mollie connection'], 500);
        }
    }
}
