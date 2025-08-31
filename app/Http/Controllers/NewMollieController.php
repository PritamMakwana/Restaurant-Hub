<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Order;
use App\Models\Seller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\CartHelperTrait;
use App\Traits\CreateOrderTrait;
use Illuminate\Support\Facades\DB;
use Mollie\Laravel\Facades\Mollie;
use Illuminate\Support\Facades\Auth;
use App\Services\MolliePaymentService;
use Illuminate\Support\Facades\Session;
use App\Facades\Cart;
use App\Http\Requests\PaymentSuccessRequest;

class NewMollieController extends Controller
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

    /**
     * Page redirection after the successfull payment
     * @method GET /payment-success
     * @param PaymentSuccessRequest $request
     * @return Renderable
     */
    public function paymentSuccess(Request $request)
    {
        try {
            $order = Order::where('order_number', $request->o)->first();
            $mollie = new \Mollie\Api\MollieApiClient();
            if ($order->restaurant->mollie_connection == 'single_payment') {
                $mollie->setApiKey(env('MOLLIE_API_KEY'));
    
            } elseif ($order->restaurant->mollie_connection == 'mollie_connect') {
                $sellerMollieToken = (new MolliePaymentService($order))->getSellerMollieToken();
                $mollie->setAccessToken($sellerMollieToken['access_token']);
            }
            $payment = $mollie->payments->get($order->transaction_id);
            
            if (!$order) {
                throw new Exception("Order not found! Please Try Again!");
            }
            \Log::info('============payment detail========');
            \Log::info(json_encode($payment)); 
            \Log::info('============payment detail========');
            if ($payment->status == 'paid') {
                if (!$order->orderBelongsToUser()) {
                    throw new Exception("Invalid Request! Please Try Again!");
                }
                if (Session::get('current_order_number') == $order->order_number) {

                    $order->update([
                        'order_status' => 'order_placed'
                    ]);
                    session()->forget(['newPrice', 'couponDiscountPercent', 'discountApplied', 'appliedCouponCode', 'current_order_number']);
                }
                //Send E-Mails
                $this->sendOrderNotifications($order);
                $order->load('orderItems', 'restaurant');
                if (getConfig('receipt_printed_' . $order->restaurant->sellers->id) == 'yes') {
                    $order->update([
                        'order_status' => 'order_processing',
                    ]);
                    $this->generateReceipt($order->restaurant->sellers->id);
                }
                Cart::destroy();
                return view('frontend.payment.onlinepayment', compact('order'));
            } else {
               return redirect()->to('/');
            }
        } catch (Exception $e) {
            dd($e);
            return redirect()->route('homepage')->with('error', $e->getMessage());
        }
    }

    /**
     * Auth the mollie code and return to connect Page
     * @return \Illuminate\Routing\Redirector|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $provider = new \Mollie\OAuth2\Client\Provider\Mollie([
            'clientId' => env('MOLLIE_CLIENT_ID'),
            'clientSecret' => env('MOLLIE_CLIENT_SECRET'),
            'redirectUri' => env('MOLLIE_REDIRECT_URI'),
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
            $sellerId = Auth::guard('seller')->user()->id;
            $resturant = Restaurant::where('seller_id', $sellerId)->first();
            $ch = curl_init();
            $redirectUri = env('MOLLIE_REDIRECT_URI');
            $clientId = env('MOLLIE_CLIENT_ID');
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
            $decodedData = json_decode($result);

            $mollie = new \Mollie\Api\MollieApiClient();
            $mollie->setAccessToken($decodedData->access_token);

            $profile = $mollie->profiles->create([
                "name" => "Resturant Hub",
                "website" => "https://restauranthub.eu/product/restaurantpage/" . $resturant->id,
                "email" => Auth::guard('seller')->user()->email,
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
            $seller = Seller::where('id', $sellerId)->firstOrFail();
            $seller->mollie_token = $decodedResponseData;
            $seller->update();
            return redirect()->route('seller.mollie.index');
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Revoke the mollie account
     * @method GET seller/connect-mollie-revoke-account
     */
    public function revokeMollieAccount()
    {
        try {
            DB::beginTransaction();
            $sellerId = Auth::guard('seller')->user()->id;
            $seller = Seller::where('id', $sellerId)->firstOrFail();
            $decodedMollieToken = json_decode($seller->mollie_token);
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
        $clientId = env('MOLLIE_CLIENT_ID');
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
        return json_decode($result);
    }

    /**
     * 
     * This function is just for static page for the mollie
     * after receiving payment through the mobile application	
     */
    public function mobilePaymentSuccess()
    {
        return view('frontend.payment.mollie_mobile_payment');
    }

    /**
     * This function is used to handle webhook requqest coming from
     * the mollie payment
     * 
     * @method POST mollie-webhook
     * @param Request $request
     * @return boolean
     */
    public function mollieWebhook(Request $request)
    {   
        $order = Order::where('transaction_id', $request->id)->first();
        $mollie = new \Mollie\Api\MollieApiClient();

        if ($order->restaurant->mollie_connection == 'single_payment') {
            $mollie->setApiKey(env('MOLLIE_API_KEY'));

        } elseif ($order->restaurant->mollie_connection == 'mollie_connect') {
            $sellerMollieToken = (new MolliePaymentService($order))->getSellerMollieToken();
            $mollie->setAccessToken($sellerMollieToken['access_token']);
        }
        
        $payment = $mollie->payments->get($request->id);

        if($order->order_status == '' && $payment->status == 'paid') {
            $order->update([
                'order_status' => 'order_placed',
            ]);
        }
            
        return true;

    }
}