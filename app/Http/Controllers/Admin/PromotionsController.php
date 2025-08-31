<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\User;
use App\Notifications\NewCouponNotification;
use Illuminate\Support\Facades\Notification;

use Exception;

class PromotionsController extends Controller
{
    /*
    |
    |
    |
    | This controller is used to manage the Promotions
    |
    |
    |
    */

    /**
     * This function is used to show the Promotions Index
     * @method GET /promotions
     * @return Renderable
     */

    public function index()
    {
        $restaurants = Restaurant::all();
        $coupons = Coupon::orderBy('id', 'DESC')->get();
        return view('admin.promotions.index', compact('restaurants', 'coupons'));
    }

    /**
     * This function is used to add the coupon
     * @method POST /admin/add-coupon
     * @param Request
     * @return Renderable
     */

    public function addCoupon(Request $request)
    {
        try {
            $request->validate([
                'coupon_name' => 'required|min:3',
                'coupon_code' => 'required|min:3',
                'coupon_description' => 'required',
                'percent_off' => 'required|integer|between:0,100',
                'uses_limit' => 'required|integer',
                'coupon_status' => 'required|in:0,1',
                'coupon_validity' => 'required|date',
            ]);
            $coupon = Coupon::create($request->except('_token'));
            $users = User::where('email', '!=', null)->get();
            Notification::send($users, new NewCouponNotification($coupon));
            return redirect()->back()->with('success', "Coupon Added Successfully");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to edit the Coupon
     * @method GET /admin/edit-coupon/{coupon}
     * @return JSON
     */

    public function edit(Coupon $coupon)
    {
        try {
            return response()->json(['success' => true, 'data' => $coupon]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }

    /**
     * This function is used to add the coupon
     * @method POST /admin/add-coupon
     * @param Request
     * @return Renderable
     */

    public function update(Request $request, Coupon $coupon)
    {
        try {
            $request->validate([
                'coupon_name' => 'required|min:3',
                'coupon_code' => 'required|min:3',
                'coupon_description' => 'required',
                'percent_off' => 'required|integer|between:0,100',
                'uses_limit' => 'required|integer',
                'coupon_status' => 'required|in:0,1',
                'coupon_validity' => 'required|date',
            ]);
            $coupon->update($request->except('_token'));
            return redirect()->back()->with('success', "Coupon Updated Successfully");
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to edit the Coupon
     * @method GET /admin/delete-coupon/{coupon}
     * @return JSON
     */

    public function destroy(Coupon $coupon)
    {
        try {
            $coupon->delete();
            return response()->json(['success' => true, 'message' => 'Coupon Deleted Successfully']);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }
    }
}
