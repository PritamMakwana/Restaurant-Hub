<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guest;
use Illuminate\Support\Facades\Auth;
use Exception;
use App\Traits\CartHelperTrait;
use App\Facades\Cart;

class GuestUserController extends Controller
{

    use CartHelperTrait;

    private $cartIdentifier;

    public function __construct()
    {
        if (!getConfig('guest_checkout') || getConfig('guest_checkout') === 'disable') {
            abort(404);
        }
        $this->middleware(function ($request, $next) {
            $this->cartIdentifier = $this->getCartIdentifier();
            Cart::instance('cart')->restore($this->cartIdentifier);
            return $next($request);
        });
    }
    /**
     * This function is used to create the Guest User Account
     * Make sure Cart is not empty
     * @method POST /guest/create-guest-account
     * @param Request
     * @return JSON
     */

    public function createAccount(Request $request)
    {
        try {
            if (count(Cart::content()) == 0) {
                throw new Exception(trans('msg.add_excp'));
            }
            $request->validate([
                'name' => 'required|min:3',
                'email' => 'required|email',
                'phone' => 'required',
                'address_register' => 'required',
                'postcode_register' => 'required',
                'city_register' => 'required',
            ]);
            $checkIfGuestExist = $this->checkIfGuestAccountAlreadyExists($request);
            if ($checkIfGuestExist) {
                $guest = $checkIfGuestExist;
            } else {
                $guest = Guest::create($request->only('name', 'email', 'phone'));
            }
            $guest->customerAddresses()->create([
                'name' => $request['name'],
                'phone_number' => $request['phone'],
                'address_register' => $request['address_register'],
                'city_register' => $request['city_register'],
                'postcode_register' => $request['postcode_register'],
                'is_default' => '1',
            ]);
            Auth::guard('guest')->login($guest);
            return redirect()->route('checkout');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to check if the Guest User Account Already Exists
     * @param Request
     * @return Eloquent/Boolean
     */

    public function checkIfGuestAccountAlreadyExists($request)
    {
        $duplicate = Guest::where([
            'email' => $request->email,
            'phone' => $request->phone
        ])->first();

        if ($duplicate) {
            return $duplicate;
        }

        return false;
    }
}
