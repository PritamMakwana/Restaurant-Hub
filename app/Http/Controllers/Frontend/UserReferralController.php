<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ReferralCommissionTransfer;
use App\Models\UserReferral;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserReferralController extends Controller
{

    /**
     * Displays the referral manager page with the user's referral details.
     *
     * This function performs the following actions:
     * 1. Retrieves the ID and details of the currently authenticated user.
     * 2. Fetches the user's referrals from the database, including the referred user's name.
     * 3. Calculates the total commission amount earned by the user from referrals.
     * 4. Counts the total number of referrals made by the user.
     * 5. Retrieves the user's referral code.
     * 6. Returns a view with the referral data to be displayed on the referral manager page.
     * 7. Handles any exceptions by redirecting back with an error message.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */

    public function index()
    {
        try {
            $userId = Auth::id();
            $user = Auth::user();
            $userReferrals = DB::table('user_referrals')
                ->leftJoin('users', 'user_referrals.user_id', '=', 'users.id')
                ->select('user_referrals.*', 'users.name as name')
                ->where('user_referrals.referred_by', $userId)
                ->get();
            $commission_amount = UserReferral::where('referred_by', $userId)->sum('commission_amount');
            $referral_count = UserReferral::where('referred_by', $userId)->count();
            $referral_code = $user->referral_code ?? '';
            return view('frontend.body.referral_manager', compact('userReferrals', 'commission_amount', 'referral_count', 'referral_code'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Handles the storage of a transfer request for referral commission.
     *
     * This function performs the following actions:
     * 1. Retrieves the ID of the currently authenticated user.
     * 2. Calculates the total commission amount for the authenticated user.
     * 3. Creates a new transfer request in the `ReferralCommissionTransfer` table with the provided details.
     * 4. Returns a JSON response indicating success or failure.
     * @param \Illuminate\Http\Request $request The request object containing transfer details.
     * @return \Illuminate\Http\JsonResponse A JSON response indicating success or failure of the operation.
     */

    public function store(Request $request)
    {
        $request->validate([
            'accountHolderName' => 'required|string',
            'bankName' => 'required|string',
            'accountNumber' => 'required|string',
        ]);

        $userId = Auth::id();

        $existingTransfer = ReferralCommissionTransfer::where('user_id', $userId)
            ->where('transfer_status', 'requested')
            ->first();

        if ($existingTransfer) {
            return response()->json([
                'success' => false,
                'message' => 'You already have a pending transfer request. Please wait until it is processed.'
            ]);
        }

        $commission_amount = UserReferral::where('referred_by', $userId)->sum('commission_amount');

        if ($commission_amount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'No commission amount available for transfer.'
            ]);
        }

        ReferralCommissionTransfer::create([
            'user_id' => $userId,
            'transfer_status' => 'requested',
            'account_holder_name' => $request->accountHolderName,
            'bank_name' => $request->bankName,
            'account_number' => $request->accountNumber,
            'amount' => $commission_amount,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Transfer request created successfully.'
        ]);
    }


    public function history()
    {
        try {
            $referrals = ReferralCommissionTransfer::where('user_id', Auth::id())->get();
            return view('frontend.body.referral_manager_history', compact('referrals'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
