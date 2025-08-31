<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Rider;
use FFI\Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RiderApprovedMail;
use App\Models\RiderWallet;

class RiderController extends Controller
{

    /**
     * Listing of all riders in admin panel 
     * @method GET admin/riders
     * @return Renderable
     */
    public function index()
    {
        try {
            $riders = Rider::all();
            $restaurants = Restaurant::get();
            // Initialize arrays for appliedRiders and approvedRiders
            $appliedRiders = [];
            $approvedRiders = [];

            foreach ($riders as $rider) {
                $restaurantIds = explode(',', $rider->restaurant_id);
                $restaurantNames = Restaurant::whereIn('id', $restaurantIds)->pluck('restaurantname')->toArray();
                $rider->restaurant_names = implode(', ', $restaurantNames);

                // Check the status and categorize riders accordingly
                if ($rider->status == 'pending' || $rider->status == 'rejected') {
                    $appliedRiders[] = $rider;
                } elseif ($rider->status == 'approved') {
                    $approvedRiders[] = $rider;
                }
            }

            return view('backend.rider.riders-listing', compact('appliedRiders', 'approvedRiders', 'restaurants'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * View particular one rider
     * @method GET admin/view-rider
     * @return Renderable
     */
    public function viewRider($id)
    {

        try {
            $rider = Rider::find($id);
            $restaurantIds = explode(',', $rider->restaurant_id);
            $restaurantNames = Restaurant::whereIn('id', $restaurantIds)->pluck('restaurantname')->toArray();
            $rider->restaurant_names = implode(', ', $restaurantNames);

            $restaurants = Restaurant::get();
            return view('backend.rider.view-rider', compact('rider', 'restaurants'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified rider in the database.
     *
     * @method PUT
     * @url /admin/rider/update/{id}
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'commission_type' => 'required|string',
            'restaurant_id' => 'required|array',
            'restaurant_id.*' => 'exists:restaurants,id',
        ]);

        try {
            $rider = Rider::findOrFail($id);
            $rider->commission_type = $request->commission_type;
            $rider->restaurant_id = implode(',', $request->restaurant_id);
            $rider->save();
            return redirect()->route('admin.riders')->with('success', 'Rider updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * approve particular one rider
     * @method GET admin/view-rider
     * @return Renderable
     */
    public function approveRider($id)
    {

        try {

            $rider = Rider::find($id);
            $rider->status = 'approved';
            $rider->save();


            // Create the rider's wallet
            $walletNumber = mt_rand(1000000000, 9999999999);
            $rider->riderWallet()->create([
                'wallet_number' => $walletNumber,
            ]);

            Mail::to($rider->email)->send(new RiderApprovedMail());

            return redirect()->route('admin.riders')->with('success', 'Approved Rider');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * reject particular one rider
     * @method GET admin/reject-rider
     * @return Renderable
     */
    public function rejectRider($id)
    {

        try {

            $rider = Rider::find($id);
            $rider->status = 'rejected';
            $rider->save();

            Mail::to($rider->email)->send(new RiderApprovedMail());

            return redirect()->route('admin.riders')->with('success', 'Rejected Rider');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


}
