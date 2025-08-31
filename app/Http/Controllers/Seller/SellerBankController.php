<?php

namespace App\Http\Controllers\seller;

use App\Http\Controllers\Controller;
use App\Models\SellerBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerBankController extends Controller
{
    /** list wallet and transactions details
     *@method seller/wallet 
     * @return render
    */
    public function index() {
        
        $sellerId = Auth::guard('seller')->user()->id;
        
        $sellerBank = SellerBank::where('seller_id', $sellerId)->first();

        return view('seller/bank-details', compact('sellerBank'));

    }
    

     /** list wallet and transactions details
     *@method seller/wallet 
     * @return render
    */
    public function storeOrUpdate(Request $request) {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|numeric',
            'confirm_account_number' => 'required|numeric|same:account_number'
        ]);
    
        try {
            $seller = Auth::guard('seller')->user();
            
            $sellerBank = SellerBank::where('seller_id', $seller->id)->first();
    
            if ($sellerBank) {
                // Update the existing bank details
                $sellerBank->update([
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number
                ]);
            } else {
                // Create new bank details
                SellerBank::create([
                    'seller_id' => $seller->id,
                    'bank_name' => $request->bank_name,
                    'account_number' => $request->account_number
                ]);
            }
    
            return redirect()->route('seller.bank')->with('success', 'Bank details saved successfully.');
        } catch (\Throwable $th) {
            // Handle any errors
            return redirect()->route('seller.bank')->with('error', 'An error occurred while saving the bank details.');
        }
    }
}
