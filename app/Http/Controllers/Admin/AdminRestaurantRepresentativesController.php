<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Configuration;
use App\Models\RestaurantRepresentative;
use App\Models\RestaurantRepresentativesPayout;
use Exception;
use Illuminate\Http\Request;

class AdminRestaurantRepresentativesController extends Controller
{
    /**
     * Display a listing of the restaurant representatives.
     * 
     * @method GET
     * @url /admin/restaurant-representatives
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('backend.restaurant_representative.list');
    }

    /**
     * Fetch all restaurant representatives.
     * 
     * @method GET
     * @url /admin/restaurant-representatives/fetch-restaurant-representatives
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchRestaurantRepresentatives()
    {
        $restaurantRepresentatives = RestaurantRepresentative::get();
        return response()->json([
            'restaurantRepresentatives' => $restaurantRepresentatives,
        ]);
    }

    /**
     * Display the details of a specific restaurant representative.
     * 
     * @method GET
     * @url /admin/restaurant-representatives/details/{id}
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function view($id)
    {
        $representative = RestaurantRepresentative::with('commissions.seller')->findOrFail($id);
        $payout = RestaurantRepresentativesPayout::where('restaurant_representatives_id', $id)->get();
        return view('backend.restaurant_representative.view', compact('representative', 'payout'));
    }

    /**
     * Update the payout status of a specific restaurant representative.
     * 
     * @method POST
     * @url /admin/restaurant-representatives/restaurant-representatives-update-payout
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePayout(Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,disapproved',
            'note' => 'nullable|string',
        ]);

        $payout = RestaurantRepresentativesPayout::findOrFail($request->payout_id);
        $payout->update($validated);

        return redirect()->back()->with('success', 'Payout updated successfully.');
    }

    /**
     * Show the restaurant representative commission settings page.
     * 
     * @method GET
     * @url /admin/restaurant-representatives/setting
     *
     * @return \Illuminate\View\View
     */
    public function setting()
    {
        $configuration = Configuration::where('key', 'resturant_represent_commission')->first();
        return view('backend.restaurant_representative.setting', compact('configuration'));
    }

    /**
     * Save the updated restaurant representative commission settings.
     * 
     * @method POST
     * @url /admin/restaurant-representatives/setting-save
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function settingSave(Request $request)
    {
        try {
            Configuration::updateOrCreate(['key' => 'resturant_represent_commission'], [
                'key' => 'resturant_represent_commission',
                'value' => $request->commission_amount,
            ]);
            return redirect()->back()->with('success', 'Commission Amount Updated Successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
