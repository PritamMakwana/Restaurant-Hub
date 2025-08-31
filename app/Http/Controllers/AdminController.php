<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\Models\Admin;
use App\Models\Order;
use App\Models\User;
use App\Models\Seller;
use App\Traits\ComissionTrait;


use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    use ComissionTrait;
    public function Index()
    {
        return view('admin.admin_login');
    } //end method


    public function Dashboard()
    {
        $totalUsers = User::count();
        $totalSellers = Seller::count();

        $todayDate = Carbon::today()->toDateString();
        $thisMonth = Carbon::now()->month;
        $thisYear = Carbon::now()->year;


        $orders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->get();
        $totalNewOrders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->where('order_status', 'order_placed')->count();

        $totalCancelOrder = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->where('order_status', 'order_cancelled_by_seller')->count();

        $totalOrders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->count();
        $todayOrders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->whereDate('order_date', $todayDate)->count();


        $thisMonthOrders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->whereMonth('order_date', $thisMonth)
            ->whereYear('order_date', $thisYear)->count();
        $thisYearOrders = Order::where('order_status', '!=', '')->where('transaction_id', '!=', '')->whereYear('order_date', $thisYear)->count();

        $totalComission = $this->getTotalAdminComission();

        return view('admin.index', compact('totalOrders', 'totalUsers', 'totalSellers', 'todayOrders', 'thisMonthOrders', 'thisYearOrders', 'totalNewOrders', 'totalCancelOrder', 'totalComission'));
    } // end method




    public function Login(Request $request)
    {
        //    dd($request->all());

        $check = $request->all();
        if (Auth::guard('admin')->attempt(['email' => $check['email'], 'password' => $check['password']])) {
            if (Auth::guard('admin')->user()->stauts) {
                return redirect()->route('admin.dashboard')->with('error', 'Admin login successfully');
            } else {
                Auth::guard('admin')->logout();
                return back()->with('error', 'Your login is disabled, please contact superadmin');
            }
        } else {
            return back()->with('error', 'Invalid Email or Password');
        } //end method
    }

    public function AdminLogout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('login_form')->with('error', 'Admin logout successfully');
    }     // end method

    public function AdminRegister()
    {
        return view('admin.admin_register');
    } // end method


    public function AdminRegisterCreate(Request $request)
    {
        Admin::insert([
            //    dd($request->all());

            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),







            // 'create_at' => Carbon::now(),


        ]);

        return redirect()->route('login_form')->with('error', 'Admin created successfully');
    } // end method
}
