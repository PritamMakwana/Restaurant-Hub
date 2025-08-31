<?php

namespace App\Http\Controllers\seller;

use App\Http\Controllers\Controller;
use App\Models\PayOut;
use App\Models\SellerWallet;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class SellerWalletController extends Controller
{
    /** list wallet and transactions details
     *@method seller/wallet 
     * @return render
    */
    public function index() {
        
        $seller = Auth::guard('seller')->user();
        
        $seller->load('sellerWallet.sellerWalletTransactions', 'payOuts', 'sellerBank');

        $hasPendingPayout = $seller->payOuts->contains('status', 'pending');
 
        return view('seller/wallet-details', compact('seller', 'hasPendingPayout'));

    }


     /**
     * View particular wallet of a rider
     * @method GET seller/wallet/transactions/{sellerWallet}
     * @return Render DataTable
     */

     public function getTransactions(SellerWallet $sellerWallet)
     {
         try {
             $transactions = $sellerWallet->sellerWalletTransactions()->with('rider');
 
             return DataTables::of($transactions)
                 ->addColumn('type', function ($transaction) {
                     $type = $transaction->type === 'credit' ? 'badge-success' : 'badge-info';
                     return '<span class="badge p-1 rounded-pill text-white ' . $type . '">' . ucfirst($transaction->type) . '</span>';
                 })
                 ->addColumn('created_at', function ($transaction) {
                     return Carbon::parse($transaction->created_at)->format('Y-m-d h:i A');
                 })
                 ->addColumn('rider_name', function ($transaction) {
                    return $transaction->rider ? $transaction->rider->name.'(Rider)' : null;
                })
                 ->rawColumns(['type'])
                 ->make(true);
         } catch (Exception $e) {
             return response()->json(['error' => $e->getMessage()], 500);
         }
     }

      /** list of payout details
     *@method seller/payouts 
     * @return render
     */
    public function payouts()
    {

        $seller = Auth::guard('seller')->user();

        $payouts = PayOut::where('seller_id', $seller->id)->get();

        return view('seller/payouts', compact('payouts'));
    }


    /** request for payout amount of a seller
     *@method seller/payout-request 
     * @return render
     */
    public function requestPayout()
    {

        try {
            $seller = Auth::guard('seller')->user();

            $amount = $seller->sellerWallet->balance;

            $seller->payOuts()->create([
                'amount' => $amount,
                'status' => 'pending',
            ]);

            return redirect()->back()->with('success', 'Payout request submitted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to submit payout request: ' . $e->getMessage());
        }
    }
 
}
