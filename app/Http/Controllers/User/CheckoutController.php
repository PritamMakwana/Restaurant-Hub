<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Facades\Cart;
use Illuminate\Http\Request; 

class CheckoutController extends Controller
{
    public function CheckoutStore(Request $request)
    {
       
        $data = array();
        $data['username'] = $request->username;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['address'] = $request->address;
        $data['city'] = $request->city;
        $data['postcode'] = $request->postcode;
        $data['notes'] = $request->notes;

        $cartTotal = Cart::subtotal();
        $restaurants = Restaurant::orderBy('id', 'ASC');

        if ($request->payment_method == 'bc') {
            return view('frontend.payment.onlinepayment', compact('data', 'cartTotal', 'restaurants'));
        } else {
            return 'cash';
        }

    } // End method
}
