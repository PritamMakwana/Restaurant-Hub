<?php

namespace App\Http\Controllers;

use App\Models\RestaurantRepresentative;
use App\Models\RestaurantRepresentativesCommission;
use App\Models\RestaurantRepresentativesPayout;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RestaurantRepresentativesController extends Controller
{

    /**
     * Display the registration form.
     * @method GET
     * @url /restaurant-representatives/register
     */
    public function showRegisterForm()
    {
        return view('restaurant_representatives.register');
    }

    /**
     * Handle the registration request.
     * @method POST
     * @url /restaurant-representatives/register
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:restaurant_representatives',
            'password' => 'required|string|min:6',
            'mobile_number' => 'required|numeric',
            'bank_name' => 'required|string|max:255',
            'bank_account_number' => 'required|numeric',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('restaurant_representatives', 'public');
        }

        RestaurantRepresentative::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'mobile_number' => $request->mobile_number,
            'bank_name' => $request->bank_name,
            'bank_account_number' => $request->bank_account_number,
            'photo' => $photoPath,
        ]);

        return redirect()->route('restaurant-representatives.login')->with('success', 'Registration successful! Please login.');
    }

    /**
     * Display the login form.
     * @method GET
     * @url /restaurant-representatives/login
     */
    public function showLoginForm()
    {
        return view('restaurant_representatives.login');
    }

    /**
     * Handle the login request.
     * @method POST
     * @url /restaurant-representatives/login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        if (Auth::guard('restaurant-representatives')->attempt($request->only('email', 'password'))) {
            return redirect()->route('restaurant-representatives.dashboard')->with('success', 'Login successful!');
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    /**
     * Display the dashboard.
     * @method GET
     * @url /restaurant-representatives/dashboard
     */
    public function dashboard()
    {
        $representativeId = Auth::guard('restaurant-representatives')->user()->id;
        $commissions = RestaurantRepresentativesCommission::where('restaurant_representatives_id', $representativeId)->get();
        $totalCommission = $commissions->sum('commission_amount');

        $restaurantRepresentatives = $commissions->count();

        $restaurantRepresentativesPayout = RestaurantRepresentativesPayout::with('representative')->where('restaurant_representatives_id', $representativeId)->where('status', 'approved')->sum('payout_amount');

        return view('restaurant_representatives.dashboard', compact('totalCommission', 'restaurantRepresentatives', 'restaurantRepresentativesPayout'));
    }


    /**
     * Display the table data.
     * @method GET
     * @url /restaurant-representatives/fetch-payout
     */
    public function fetchPayout()
    {
        $representativeId = Auth::guard('restaurant-representatives')->user()->id;
        $restaurantRepresentativesPayout = RestaurantRepresentativesPayout::with('representative')->where('restaurant_representatives_id', $representativeId)->get();
        return response()->json([
            'restaurantRepresentativesPayout' => $restaurantRepresentativesPayout,
        ]);
    }

    /**
     * add payout.
     * @method POST
     * @url /restaurant-representatives/store-payout
     */
    public function storePayout(Request $request)
    {
        $request->validate([
            'payout_amount' => 'required|numeric|min:0',
        ]);

        $representativeId = Auth::guard('restaurant-representatives')->user()->id;

        RestaurantRepresentativesPayout::create([
            'restaurant_representatives_id' => $representativeId,
            'payout_amount' => $request->payout_amount,
            'status' => 'pending',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Payout added successfully!']);
    }

    /**
     * Logout the current user.
     * @method GET
     * @url /restaurant-representatives/logout
     */
    public function logout()
    {
        Auth::guard('restaurant-representatives')->logout();
        return redirect()->route('restaurant-representatives.login')->with('success', 'Logged out successfully.');
    }
}
