<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ReferralCommissionTransfer;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UserReferralApiController extends Controller
{
    /**
     * Store referral data for the authenticated user.
     * 
     * @method POST
     * @url    /api/referral/payout/request
     * @param  Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function payoutRequest(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'transfer_status' => 'required|in:requested,transferred',
                'account_holder_name' => 'required|string|max:255',
                'bank_name' => 'required|string|max:255',
                'account_number' => 'required|string|max:50',
                'amount' => 'required|numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation errors',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $referral = ReferralCommissionTransfer::create([
                'user_id' => $request->user_id,
                'transfer_status' => $request->transfer_status,
                'account_holder_name' => $request->account_holder_name,
                'bank_name' => $request->bank_name,
                'account_number' => $request->account_number,
                'amount' => $request->amount,
            ]);

            $data = [
                'success' => true,
                'message' => 'Referral created successfully',
                'data' => $referral,
            ];

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * Retrieve referral data for the authenticated user.
     * 
     * @method GET
     * @url    /api/referral/payout/history
     * @return \Illuminate\Http\JsonResponse
     */
    public function payoutHistory(Request $request)
    {
        try {
            $referrals = ReferralCommissionTransfer::where('user_id', $request->user_id)->get();
            if ($referrals->isEmpty()) {
                $return = ['data' => null, 'type' => 'error', 'errorMessage' => 'No referral commission transfers found for this user'];
                return responseMessage($return);
            }
            $data = [
                'success' => true,
                'data' => $referrals,
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
