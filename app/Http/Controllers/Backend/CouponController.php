<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MultiImg;
use Carbon\Carbon;
use App\Models\Restaurant;
use App\Models\Coupon;

class CouponController extends Controller
{
    public function CouponView()
    {
        $coupons = Coupon::orderBy('id', 'DESC')->get();
        $restaurants = Restaurant::orderBy('restaurantname', 'ASC')->get();

        return view('backend.coupon.view_coupon', compact('coupons', 'restaurants'));
    } // End method

    public function CouponStore(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required',
            'restaurant_name' => 'required',
            'coupon_name' => 'required',
            'coupon_discount' => 'required',
            'coupon_validity' => 'required',

        ]);
        Coupon::insert([
            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'created_at' => Carbon::now(),

        ]);

        $notification = array(
            'message' => 'Coupon Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    } // End Method


    public function CouponEdit($id)
    {
        $coupons = Coupon::findOrFail($id);
        return view('backend.coupon.edit_coupon', compact('coupons'));
    }


    public function CouponUpdate(Request $request, $id)
    {

        Coupon::findOrFail($id)->update([
            'restaurant_id' => $request->restaurant_id,
            'restaurant_name' => $request->restaurant_name,
            'coupon_name' => strtoupper($request->coupon_name),
            'coupon_discount' => $request->coupon_discount,
            'coupon_validity' => $request->coupon_validity,
            'created_at' => Carbon::now(),

        ]);

        $notification = array(
            'message' => 'Coupon Updated Successfully',
            'alert-type' => 'info'
        );

        return redirect()->route('manage-coupon')->with($notification);
    } // End Method

    public function CouponDelete($id)
    {

        Coupon::findOrFail($id)->delete();
        $notification = array(
            'message' => 'Coupon Deleted Successfully',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    }

    // Coupon Active //
    public function CouponInActive($id)
    {

        Coupon::findOrFail($id)->update(['status' => 0]);


        $notification = array(
            'message' => 'Coupon Inactive Successful.',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    } // End method

    public function CouponActive($id)
    {

        Coupon::findOrFail($id)->update(['status' => 1]);


        $notification = array(
            'message' => 'Coupon is activated Successful.',
            'alert-type' => 'info'
        );

        return redirect()->back()->with($notification);
    }
}