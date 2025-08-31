<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SellerRegister;



class SellerRegisterController extends Controller
{
    /**
     * Show become seller form 
     * @method GET /become-seller
     * @return Renderable
     */

    public function submitSeller()
    {
        $sellerregisters = SellerRegister::get();
        return view('frontend.body.request_to_submit_seller', compact('sellerregisters'));
    }


    /**
     * Show become rider form 
     * @method POST /become-rider
     * @return Renderable
     */

    public function becomeSellerStore(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:seller_registers',
            'vat' => 'required|unique:seller_registers',

        ]);

        SellerRegister::insert([

            'name' => $request->name,
            'res_name' => $request->res_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'postcode' => $request->postcode,
            'city' => $request->city,
            'company_name' => $request->company_name,
            'vat' => $request->vat,
        ]);

        $notification = array(
            'message' => 'Seller request is Inserted Successfully',
            'alert-type' => 'success'
        );


        return redirect()->back()->with($notification);
        //return view('backend.slider.slidermain_view');
    }



    public function newRequestsellerView()
    {
        $newRequestSellers = SellerRegister::get();
        // $sellers = Seller::latest()->where('status', '1')->paginate(10);
        return view('seller.new_request_seller_view', compact('newRequestSellers'));
    } // End method

}