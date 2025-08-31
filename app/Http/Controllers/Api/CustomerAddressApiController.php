<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Models\CustomerAddress;
use App\Traits\CartHelperTrait;
use App\Traits\CreateOrderTrait;
use App\Http\Controllers\Controller;
use App\Models\DeliveryChargeRestaurant;
use Illuminate\Support\Facades\Validator;
use App\Models\DeliveryChargeRestaurantDistance;
use App\Models\Openingshour;
use App\Traits\MinimumOrderForCODTrait;
use App\Traits\CheckoutTrait;
use Illuminate\Support\Facades\Http;

class CustomerAddressApiController extends Controller
{

    use CreateOrderTrait, CartHelperTrait, MinimumOrderForCODTrait, CheckoutTrait;

    private $cartIdentifier;


    /**
     * This function is used to add new address by the user
     * @method POST /add-new-address/
     * @method POST api/checkout/add-new-address
     * @param Request
     * @return JSON
     */

    public function addCustomerAddress(Request $request)
    {
        try {
            $this->validateInputs($request);

            if (!$this->checkIfDeliveryAvailableOnPostcode($request)) {
                return;
            }
            auth()->user()->customerAddresses()->create([
                'name' => $request->name,
                'phone_number' => $request->phone,
                'address_register' => $request->address,
                'city_register' => $request->city,
                'postcode_register' => $request->post,
            ]);
            $response = ['message' => 'Address Added Successfully'];
            $return = ['data' => $response, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * This function is used to change the Delivery address of the Product
     * @param $id
     * @method POST api/checkout/change-delivery-address/
     * @return JSON
     */

    public function changeDeliveryAddress(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'address_id' => 'required|exists:customer_addresses,id',
            'resturant_id' => 'required|exists:restaurants,id',
            'order_type' => 'required|in:is_delivery,is_takeaway',
        ]);

        // If validation fails, return a response with error messages
        if ($validator->fails()) {
            return response()->json([
                'type' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {

            $chargeDetails = null;
            $restaurantAddressFind = Restaurant::where('id', $request->resturant_id)->first();
            $customerAddressFind = CustomerAddress::where('id', $request->address_id)->first();

            if ($restaurantAddressFind->mollie_connection == 'mollie_connect') {
                if ($restaurantAddressFind->sellers->mollie_token != null) {

                    $comissions = Openingshour::where('restaurant_id', $request->resturant_id)->select('admin_commission', 'delivery_commission')->first();
                    if ($comissions) {
                        if ($request->order_type == 'is_delivery') {
                            $comissionAmount = (int) (str_replace('%', '', $comissions['admin_commission']) + str_replace('%', '', $comissions['delivery_commission']));
                        }
                        $comissionAmount =  (int) str_replace('%', '', $comissions['admin_commission']);
                    }
                    
                    $tokenDetails = json_decode($restaurantAddressFind->sellers->mollie_token, true);
                    $data = [
                        'grant_type' => 'refresh_token',
                        'refresh_token' => $tokenDetails['refresh_token'],
                    ];
                    $mollieAuth = Http::withBasicAuth(env('MOLLIE_CLIENT_ID'), env('MOLLIE_CLIENT_SECRET'))
                        ->post('https://api.mollie.com/oauth2/tokens', $data);
                    $mollieAuth->throw();
                    $response = json_decode($mollieAuth->body(), true);
                    $mollieConnect = [
                        'access_token' => $response['access_token'],
                        'profile_id' => $tokenDetails['profile_id'],
                        'commission_amount' => $comissionAmount ?? 0,
                    ];
                }
            }
            if ($request->order_type == 'is_delivery') {

                if ($customerAddressFind->lat === null || $customerAddressFind->long === null || $restaurantAddressFind->latitude === null || $restaurantAddressFind->longitude === null) {

                    return response()->json([
                        'type' => 'error',
                        'message' => 'Invalid customer or restaurant location coordinates.'
                    ], 422);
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
                    $chargeDetails = null;


                    $deliveryChargeRestaurant = DeliveryChargeRestaurant::where("restaurant_id", $request->resturant_id)->first();
                    if($deliveryChargeRestaurant) {
                        $deliveryChargeRestaurantDistance = DeliveryChargeRestaurantDistance::where("delivery_charges_restaurant_id", $deliveryChargeRestaurant->id)->get();

                        foreach ($deliveryChargeRestaurantDistance as $charge) {
                            $from = (float) $charge->from;
                            $to = (float) $charge->to;
    
                            if ($distance >= $from && $distance <= $to) {
                                $chargeDetails = [
                                    'distance' => $distance,
                                    'charge' => $charge->charge,
                                ];
                                break;
                            }
                        }
                    }

                    if ($chargeDetails == null) {
                        $chargeDetails = [
                            'distance' => $distance,
                            'message' => 'No delivery charge found for the specified distance.'
                        ];
                    }
                }
            } else {

                $chargeDetails = [
                    'charge' => 0,
                    'message' => 'Selected takeaway.'
                ];
            }


            $data = $this->getMinOrder($request->address_id, $request->resturant_id, $request->order_type);


            if ($this->checkIfUserCanPlaceCOD($request->resturant_id, $restaurantAddressFind->seller_id)) {
                $codApplicable = true;
            }
            if ($this->ifRestaurantMollieEnabled($request->resturant_id)) {
                $molliePaymentVialbale = true;
            }
            if ($restaurantAddressFind->stripe_connection == 'active') {
                $stripePaymentActive = true;
            }
            $activePaymentMethod = [
                'mollie_payment' =>  $molliePaymentVialbale ?? false,
                'cod_payment' => $codApplicable ?? false,
                'stripe_payment' => $stripePaymentActive ?? false,
            ];
            $data['chargeDetails'] = $chargeDetails;
            $data['activePaymentMethod'] = $activePaymentMethod;
            $data['mollie_connect_data'] = $mollieConnect ?? null;
            $data['mollie_connection'] = $restaurantAddressFind->mollie_connection ?? null;
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }


    /**
     * This function is used to validate the user inputs
     */

    public function validateInputs($request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required|integer',
            'address' => 'required',
            'city' => 'required',
            'post' => 'required',
        ]);
    }

    /**
     * This function is used to check if the customer delivery address is duplicate or not
     * @param Request
     * @return Boolean
     */
}