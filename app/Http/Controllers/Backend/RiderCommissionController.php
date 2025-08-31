<?php

namespace App\Http\Controllers\Backend;

use Exception;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\RiderCommissionHistory;
use App\Models\RiderRestaurantCommission;

class RiderCommissionController extends Controller
{

    /**
     * Display a listing of the rider commissions.
     * 
     * @url: /admin/rider/commission
     * @method: GET
     * 
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function commission()
    {
        try {
            $resturants = Restaurant::get();
            $resturantRiderCommissions = RiderRestaurantCommission::get();
            return view('backend.rider.commission.index', compact('resturants', 'resturantRiderCommissions'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store a newly created rider commission in the database.
     * 
     * @url: /admin/rider/commission/store
     * @method: POST
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $rules = [
            'basis' => 'required|string',
        ];

        if ($request->basis == 'restaurant') {
            $rules['restaurant_id'] = 'required|array|min:1';
            $rules['restaurant_amount'] = 'required|numeric|min:0';
        } else {
            $rules['from'] = 'required|string';
            $rules['to'] = 'required|string';
            $rules['distance_amount'] = 'required|numeric|min:0';
        }

        $request->validate($rules);

        try {
            $data = [
                'basis_of_type' => $request->basis,
                'commission_type' => $request->commission_type ?? 'flat',
                'amount' => $request->restaurant_amount ?? $request->distance_amount,
            ];

            if ($request->basis == "restaurant") {
                $restaurantIds = $request->input('restaurant_id', []);
                $data['restaurant_id'] = implode(',', $restaurantIds);
            } else {
                $data['from'] = $request->from;
                $data['to'] = $request->to;
            }

            RiderRestaurantCommission::create($data);
            return redirect()->route('admin.riders.commission')->with('success', 'Successfully added');
        } catch (Exception $e) {
            return redirect()->route('admin.riders.commission')->with('error', $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified rider commission.
     * 
     * @url: /admin/rider/commission/edit/{id}
     * @method: GET
     * 
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function edit($id)
    {
        $resturantRiderCommissions = RiderRestaurantCommission::findOrFail($id);

        if ($resturantRiderCommissions) {
            return response()->json([
                'status' => 200,
                'resturantRiderCommissions' => $resturantRiderCommissions,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No Rider Commissions Found.'
            ]);
        }
    }


    /**
     * Update the specified rider commission in the database.
     * 
     * @url: /admin/rider/commission/update
     * @method: POST
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $RiderRestaurantCommission = RiderRestaurantCommission::findOrFail($request->id);

        $rules = [
            'basis_edit' => 'required|string',
        ];

        if ($request->basis_edit == 'restaurant') {
            $rules['restaurant_id_edit'] = 'required|array|min:1';
            $rules['restaurant_amount_edit'] = 'required|numeric|min:0';
        } else {
            $rules['from_edit'] = 'required|string';
            $rules['to_edit'] = 'required|string';
            $rules['distance_amount_edit'] = 'required|numeric|min:0';
        }

        // Validate the request
        $request->validate($rules);

        try {
            if ($request->basis_edit == "restaurant") {
                $restaurantIds = $request->input('restaurant_id_edit', []);
                $restaurantIdsString = implode(',', $restaurantIds);
                $RiderRestaurantCommission->update([
                    'basis_of_type' => $request->basis_edit,
                    'restaurant_id' => $restaurantIdsString,
                    'commission_type' => $request->restaurant_commission_type_edit,
                    'amount' => $request->restaurant_amount_edit,
                ]);
            } else {
                $RiderRestaurantCommission->update([
                    'basis_of_type' => $request->basis_edit,
                    'from' => $request->from_edit,
                    'to' => $request->to_edit,
                    'amount' => $request->distance_amount_edit,
                    'commission_type' => 'flat',
                ]);
            }
            return redirect()->route('admin.riders.commission')->with('success', 'Successfully Updated');
        } catch (Exception $e) {
            return redirect()->route('admin.riders.commission')->with('error', $e->getMessage());
        }

    }


    /**
     * Remove the specified rider commission from the database.
     * 
     * @url: /admin/rider/commission/destroy/{id}
     * @method: GET
     * 
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        try {

            $RiderRestaurantCommission = RiderRestaurantCommission::findOrFail($id);
            $RiderRestaurantCommission->delete();

            return redirect()->route('admin.riders.commission')->with('success', 'Successfully Deleted');
        } catch (Exception $e) {
            return redirect()->route('admin.riders.commission')->with('error', $e->getMessage());
        }
    }


    /**
     * Get rider commission histories.
     *
     * This method retrieves all rider commission histories with specific statuses 
     * and passes them to the view for display.
     *
     * @return \Illuminate\View\View
     * @url /admin/rider/commission/histories
     * @method GET
     */
    public function getRiderCommissionHistories()
    {
        try {
            $resturantRiderCommissionHistories = RiderCommissionHistory::with('rider')
                ->whereIn('status', ['payout_accepted', 'request_to_payout'])
                ->orderByRaw("FIELD(status, 'request_to_payout', 'payout_accepted')")
                ->get();

            return view('backend.rider.histories.index', compact('resturantRiderCommissionHistories'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Edit a specific rider commission history.
     *
     * This method retrieves a rider commission history by its ID and returns it as JSON.
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     * @url /admin/rider/commission/histories/edit/{id}
     * @method GET
     */
    public function editRiderCommissionHistories($id)
    {
        $resturantRiderCommissionHistories = RiderCommissionHistory::findOrFail($id);

        if ($resturantRiderCommissionHistories) {
            return response()->json([
                'status' => 200,
                'resturantRiderCommissionHistories' => $resturantRiderCommissionHistories,
            ]);
        } else {
            return response()->json([
                'status' => 404,
                'message' => 'No Rider Commissions Histories Found.'
            ]);
        }
    }


    /**
     * Update a rider commission history.
     *
     * This method validates the incoming request and updates the specified 
     * rider commission history's transaction ID and status.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     * @url /admin/rider/commission/histories/update
     * @method POST
     */
    public function updateRiderCommissionHistories(Request $request)
    {
        $request->validate([
            'transaction_id' => 'required|string|max:255',
        ]);

        try {
            $commissionHistory = RiderCommissionHistory::findOrFail($request->id);
            $commissionHistory->transaction_id = $request->transaction_id;
            $commissionHistory->status = 'payout_accepted';
            $commissionHistory->save();

            return redirect()->route('admin.riders.commission.histories')->with('success', 'Commission history updated successfully.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
