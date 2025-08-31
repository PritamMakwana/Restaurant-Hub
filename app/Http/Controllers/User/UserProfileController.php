<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UserReferral;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserProfileController extends Controller
{


    /**
     * This function is used to show the user profile
     * @method GET api/user/profile
     * @param UserProfileUpdateRequest $request
     * @return Renderable
     */

    public function viewProfile()
    {
        try {

            $user = auth()->guard('api')->user();
            $addresses = $user->load('customerAddresses');

            $userReferrals = UserReferral::where('referred_by', $user->id)->get();
            $referredPeople = $userReferrals->count();
            $totalCommissionAmount = $userReferrals->sum('commission_amount');


            $referral = [
                'referred_people' => $referredPeople,
                'total_commission_amount' => number_format($totalCommissionAmount, 2),
                'referral_code' => $user->referral_code,
            ];
            $data = [
                'user' => $user,
                'addresses' => $addresses,
                'referral' => $referral,
                'type' => 'success'
            ];

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This function is used to update the User Profile
     * @method POST /api/user/update-profile
     * @param Request
     * @return JSON
     */

    public function updateProfile(Request $request)
    {
        try {
            $user = $request->user();
            if ($request->has('image')) {
                $save_url = saveImage($request->file('image'), '/upload/profile');
                $user->update([
                    'profile_photo_path' => $save_url,
                ]);
            }
            $user->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);
            if (isset($request->password)) {
                $user->update([
                    'password' => Hash::make($request->name)
                ]);
            }
            if ($request->has('old_password') &&  Hash::check($request->old_password, $user->password)) {
                $user->update([
                    'password' => Hash::make($request->new_password)
                ]);
            }
            return response()->json(['success' => true, 'message' => 'Profile Updated Successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
