<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DeliveryChargeRestaurant;
use App\Models\DeliveryChargeRestaurantDistance;

class DeliveryChargesController extends Controller
{

    /**
     * Display the list of available restaurants and their delivery charges.
     * 
     * @url /admin/delivery-charges
     * @method GET
     */
    public function index()
    {
        try {
            $addedRestaurantIds = DeliveryChargeRestaurant::pluck('restaurant_id')->toArray();

            $availableRestaurants = Restaurant::whereNotIn('id', $addedRestaurantIds)->get();

            $deliveryChargesRestaurants = DeliveryChargeRestaurant::with('restaurant')->get();

            return view('backend.delivery-charges.index', compact('deliveryChargesRestaurants', 'availableRestaurants'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    /**
     * Store new restaurant delivery charges.
     * 
     * @url /admin/delivery-charges/store
     * @method POST
     * 
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id|unique:delivery_charges_restaurant,restaurant_id',
        ], [
            'restaurant_id.required' => 'Please choose a restaurant.',
            'restaurant_id.exists' => 'The selected restaurant does not exist.',
            'restaurant_id.unique' => 'The selected restaurant has already been added.',
        ]);

        DeliveryChargeRestaurant::create([
            'restaurant_id' => $request->restaurant_id,
        ]);

        return redirect()->route('admin.delivery.charges')->with('success', 'Restaurant added successfully.');
    }

    /**
     * Delete a restaurant's delivery charges.
     * 
     * @url /admin/delivery-charges/delete/{id}
     * @method DELETE
     * 
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $deliveryChargesRestaurant = DeliveryChargeRestaurant::findOrFail($id);
        $deliveryChargesRestaurant->delete();

        return redirect()->route('admin.delivery.charges')->with('success', 'Restaurant deleted successfully.');
    }

    /**
     * View the delivery charges and distance charges for a specific restaurant.
     * 
     * @url /admin/delivery-charges/view/{id}
     * @method GET
     * 
     * @param int $id
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function view($id)
    {
        try {
            $restaurantDeliveryCharge = DeliveryChargeRestaurant::with('restaurant', 'deliveryCharges')->where('id', $id)->first();

            $restaurantDeliveryChargeDistance = DeliveryChargeRestaurantDistance::where('delivery_charges_restaurant_id', $id)->get();

            return view('backend.delivery-charges.delivery-charges', compact('restaurantDeliveryCharge', 'restaurantDeliveryChargeDistance'));
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }


    /**
     * Store delivery charges based on distance for a restaurant.
     * 
     * @url /admin/delivery-charges/store-distance
     * @method POST
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function storeDistance(Request $request)
    {
        try {
            DeliveryChargeRestaurantDistance::create([
                'delivery_charges_restaurant_id' => $request->delivery_charges_restaurant_id,
                'from' => $request->from,
                'to' => $request->to,
                'charge' => $request->charge,
            ]);
            return response()->json([
                'success' => true,
                'message' => 'Delivery charges added successfully.',
                'redirect_url' => route('admin.delivery.charges.view', ['id' => $request->delivery_charges_restaurant_id]),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting the row.'
            ], 500);
        }

    }

    /**
     * Delete a specific delivery charge based on distance.
     * 
     * @url /admin/delivery-charges/delete-distance
     * @method POST
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyDistance(Request $request)
    {
        try {
            $distance = DeliveryChargeRestaurantDistance::findOrFail($request->id);
            $distance->delete();

            return response()->json([
                'success' => true,
                'message' => 'Distance deleted successfully.',
                'redirect_url' => route('admin.delivery.charges.view', ['id' => $request->delivery_charges_restaurant_id]),
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting the row.'
            ], 500);
        }
    }
}
