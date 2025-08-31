<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Auth;

class SellerMollieController extends Controller
{
  /**
   * This function returns the index file of Sellers Mollie Page
   * @method GET /seller/connect-mollie-account/
   * @return Renderable
   */
  public function index(Request $request)
  {
    $sellerId = Auth::guard('seller')->user()->id;
    if (!$sellerId) {
      $sellerId = $request->query('seller_id');
    }

    $seller = Seller::where('id', $sellerId)->firstOrFail();
    if ($seller->mollie_token != null) {
      $mollie = [
        'show_connect' => false,
        'token' => $seller->mollie_token,
      ];
    } else {
      $mollie = [
        'show_connect' => true,
      ];
    }

    // dd($mollie['token']);
    return view('seller.mollie_connect', compact('mollie'));
  } //end method
}
