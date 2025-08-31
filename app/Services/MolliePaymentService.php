<?php

namespace App\Services;

use Exception;
use App\Models\Order;
use App\Models\Openingshour;
use App\Models\Configuration;
use Mollie\Api\MollieApiClient;
use Mollie\Laravel\Facades\Mollie;
use Illuminate\Support\Facades\Http;

class MolliePaymentService
{

    private $username;
    private $password;
    private $order;

    const MOLLIE_API_ENDPOINT = "https://api.mollie.com/oauth2/tokens";


    /**
     * Set the Mollie API Key
     * @param Order $order
     */
    public function __construct($order)
    {
        try {
            $this->username = env('MOLLIE_CLIENT_ID');
            $this->password = env('MOLLIE_CLIENT_SECRET');
            $this->order = $order;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Prepare the mollie payment
     * Single Payment if enabled in configurations
     * Mollie Connect if enabled in configurations
     * Single payment if Mollie Connect is enabled but seller didn't connect his Mollie account
     * @return String (redirect_url)
     */

    public function prepareMolliePayment()
    {
        try {
            $restaurant = $this->getRestaurantFromOrder($this->order);
            $paymentType = $restaurant->mollie_connection;
            return match ($paymentType) {
                'single_payment' => $this->prepareSinglePayment(),
                'mollie_connect' => $this->prepareMollieConnectPayment(),
            };
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get the Restaurant Payment Configuration
     * @return String
     */

    public function getPaymentSetting()
    {
        try {
            $setting = Configuration::getValue('restaurant_payment');
            if (!$setting || $setting == null) {
                throw new Exception("Mollie Payment Settings Not Available");
            }
            return $setting;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get the Restaurant from the Order
     * @param Order $order
     * @return Restaurant
     */
    public function getRestaurantFromOrder(Order $order)
    {
        return $order->restaurant; // Assuming you have set up the relationship in the Order model
    }

    /**
     * Prepare the single payment
     * @return String (redirect_url)
     */

    public function prepareSinglePayment()
    {
        try {
            $mollie = new MollieApiClient();
            $mollie->setApiKey(env('MOLLIE_API_KEY'));
            $payment = $mollie->payments->create([
                'amount' => [
                    'currency' => 'EUR',
                    'value' => sprintf('%0.2f', $this->order['amount']),
                ],
                'description' => 'Payment To RestaurantHub',
                "redirectUrl" => route('payment.success', 'o=' . $this->order['order_number']),
                "webhookUrl" => route('mollie.webhook'),
                "cancelUrl" => route('checkout'),
            ]);

            $this->order->update([
                'transaction_id' => $payment->id
            ]);

            $payment = $mollie->payments->get($payment->id);
            return $payment->getCheckoutUrl();
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Prepare the single payment
     * @return String
     */

    public function prepareMollieConnectPayment()
    {
        try {
            $sellerMollieToken = $this->getSellerMollieToken();
            $comissions = $this->getRestaurantComissions();
            $mollie = new MollieApiClient();
            $mollie->setAccessToken($sellerMollieToken['access_token']);
            $applicationFee = $this->order['amount'] * $comissions / 100;
            $payment = $mollie->payments->create([
                "amount" => [
                    "currency" => "EUR",
                    "value" => sprintf('%0.2f', $this->order['amount'])
                ],
                "description" => "Payment To RestaurantHub",
                "redirectUrl" => route('payment.success', 'o=' . $this->order['order_number']),
                "cancelUrl" => route('checkout'),
                "webhookUrl" => route('mollie.webhook'),
                'testmode' => false,
                'applicationFee' => [
                    'amount' => [
                        'currency' => 'EUR',
                        'value' => sprintf('%0.2f', $applicationFee),
                    ],
                    'description' => 'Application fee is charged',
                ],
                'profileId' => $sellerMollieToken['profile_id'],
            ]);
            $this->order->update([
                'transaction_id' => $payment->id
            ]); 
            return $payment->getCheckoutUrl();
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Get Restaurant Comissions
     * @return Int
     */

    public function getRestaurantComissions()
    {
        try {
            $comissions = Openingshour::where('restaurant_id', $this->order['restaurant_id'])->select('admin_commission', 'delivery_commission')->first();
            if (!$comissions) {
                throw new Exception("Restaurant Commissions Not Found!");
            }
            if ($this->order['order_type'] == 'is_delivery') {
                return (int) (str_replace('%', '', $comissions['admin_commission']) + str_replace('%', '', $comissions['delivery_commission']));
            }
            return (int) str_replace('%', '', $comissions['admin_commission']);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Set the Seller Mollie Token
     * @return Array
     */

    public function getSellerMollieToken()
    {
        try {
            $seller = $this->order->restaurant->sellers;
            if ($seller['mollie_token'] == null) {
                throw new Exception("Seller Mollie Details Not Found!");
            }
            $tokenDetails = json_decode($seller['mollie_token'], true);
            $data = [
                'grant_type' => 'refresh_token',
                'refresh_token' => $tokenDetails['refresh_token'],
            ];
            $request = Http::withBasicAuth($this->username, $this->password)
                ->post(self::MOLLIE_API_ENDPOINT, $data);
            $request->throw();
            $response = json_decode($request->body(), true);
            return [
                'access_token' => $response['access_token'],
                'profile_id' => $tokenDetails['profile_id']
            ];
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}