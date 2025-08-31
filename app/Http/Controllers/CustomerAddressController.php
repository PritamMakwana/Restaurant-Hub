<?php

namespace App\Http\Controllers;

use App\Models\CustomerAddress;
use App\Models\User;
use App\Models\DeliveryPostcode;
use App\Models\Restaurant;
use Exception;
use Illuminate\Http\Request;
use App\Traits\CreateOrderTrait;
use App\Traits\CartHelperTrait;
use App\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use App\Traits\CheckoutTrait;

class CustomerAddressController extends Controller
{

    use CreateOrderTrait, CartHelperTrait, CheckoutTrait;

    private $cartIdentifier;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            return $next($request);
        });
    }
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
            $address = $request->address . ', ' .
                $request->city . ', ' .
                $request->post;            
            list($latitude, $longitude) = getLatLong($address);

            auth()->user()->customerAddresses()->create([
                'name' => $request->name,
                'phone_number' => $request->phone,
                'address_register' => $request->address,
                'city_register' => $request->city,
                'postcode_register' => $request->post,
                'lat' => $latitude,
                'long' => $longitude,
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
     * @method GET /change-delivery-address/{id}
     * @return JSON
     */

    public function changeDeliveryAddress(Request $request)
    {
        try {
            // $ifOrderValid = $this->validateOrder('is_delivery', $id);
            // if ($ifOrderValid['success'] != true) {
            //     return response()->json($ifOrderValid, 422);
            // }
            $data = $this->getMinOrder($request->address_id, $request->resturant_id, $request->order_type);
            return response()->json($data);
        } catch (Exception $e) {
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
            'phone' => 'required|string',
            'address' => 'required',
            'city' => 'required',
            'post' => 'required',
            'lat' => 'nullable|string',
            'long' => 'nullable|string',
        ]);
    }

    /**
     * This function is used to check if the customer delivery address is duplicate or not
     * @param Request
     * @return Boolean
     */

    public function checkCustomerDuplicateAddress($request)
    {
        if (!auth()->user()->customerAddresses()->where(['postcode_register' => $request->post])->first()) {
            return true;
        }
        response()->json([
            'error' => 'Address With This Postcode Is Already Added!',
        ], 422)->send();
        return false;
    }

    /**
     * This function is used to check if the delivery is available on an address
     * @param Request
     * @return Boolean
     */

    public function checkIfDeliveryAvailableOnPostcode($request)
    {
        if (DeliveryPostcode::where('postcode', $request->post)->first()) {
            return true;
        }
        response()->json([
            'error' => 'Delivery Not Available On This Address!',
        ], 422)->send();
        return false;
    }


    public function customerView()
    {
        $customer_addresses = CustomerAddress::latest()->paginate(20);
        $users = User::get();
        return view('userlist.userlist', compact('customer_addresses', 'users'));
    } //


    public function customerInActive($id)
    {
        User::findOrFail($id)->update(['status' => 0]);


        $notification = array(
            'message' => 'User(Customer) Status is Inactive',
            'alert-type' => 'info'
        );

        return view('userlist.userlist')->with($notification);
    } // End method


    public function customerActive($id)
    {

        User::findOrFail($id)->update(['status' => 1]);


        $notification = array(
            'message' => 'Merchant(Seller) Status is Actived',
            'alert-type' => 'info'
        );

        return view('userlist.userlist')->with($notification);
    } // End method

    /**
     * this function will update
     * customer profile
     * 
     * @method POst /customer/profile/update
     */
    public function profileUpdate(Request $request)
    {
        $data = $request->all();
        $filename = time() . '.' . request()->profile_photo_path->getClientOriginalExtension();
        request()->profile_photo_path->move(public_path('upload/user_images'), $filename);
        $data['profile_photo_path'] = url('upload/user_images') . '/' . $filename;
        $data['phone'] = $request->full;
        unset($data['_token'], $data['newPhone'], $data['full']);
        User::where('id', Auth::user()->id)->update($data);
        return redirect()->back();
    }
}
