<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PayOut;
use App\Traits\SellerWalletTrait;
use Exception;
use Illuminate\Http\Request;

class PayoutRequestController extends Controller
{
    use SellerWalletTrait;
    /** list all payout requests details
     *@method admin/payouts 
     * @return render
     */
    public function index()
    {
        $payouts = PayOut::with('seller.sellerBank')->get();

        return view('backend/payout/payout-request', compact('payouts'));
    }

    /** payout request status change approved/rejected
     *@method admin/payout-request-change-status
     * @param Request $request 
     * @param PayOut $payout 
     * @return render
     */
    public function changeStatus(Request $request, PayOut $payout)
    {
        try {
            $payout->status = $request->status;
            if ($payout->status == 'approved') {
                $payout->approved_date = now();
            } else {
                $payout->rejected_date = now();
            }
            $payout->save();

            $this->decrementSellerBalance($payout);

            return redirect()->back()->with('success', 'Payout request updated');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
