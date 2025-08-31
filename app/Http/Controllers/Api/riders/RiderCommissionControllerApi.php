<?php

namespace App\Http\Controllers\Api\riders;

use Exception;
use App\Models\Order;
use App\Models\Rider;
use App\Models\Restaurant;
use App\Models\RiderOrder;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\RiderCommissionHistory;
use App\Models\RiderRestaurantCommission;

/*  
   This controller is responsible for dealing with orders for riders.
  */

class RiderCommissionControllerApi extends Controller
{
    protected $rider;


    /** Define constructor method to get rider from auth*/
    public function __construct()
    {
        $this->rider = Auth::guard('rider-api')->user();
    }

    /** 
     * calculate commision
     * 
     * @method POST /api/rider/calculate-commission
     * @return ResponseJson
     */
    public function calculateCommission(Request $request)
    {
        try {
            $data = [];
            $commission = 0;
            $resturantLatLong = [
                'lat' => explode(",", $request->restaurant_address)[0],
                'long' => explode(",", $request->restaurant_address)[1],
            ];
            $customerLatLong = [
                'lat' => explode(",", $request->customer_address)[0],
                'long' => explode(",", $request->customer_address)[1],
            ];

            $distance = (float) calculateDistance($resturantLatLong, $customerLatLong);

            if (Auth::user()->commission_type == 'distance') {
                $commission = RiderRestaurantCommission::calculateDistanceBasisCommission($distance);
            } else {
                $rider = Auth::user();
                $restaurantId = Order::where('id', $request->order_id)->first()->restaurant_id;
                $riderRestaurantIds = explode(',', $rider->restaurant_id);

                if (in_array($restaurantId, $riderRestaurantIds)) {
                    $findCommission = RiderRestaurantCommission::where(function ($query) use ($restaurantId) {
                        $query->where('restaurant_id', 'LIKE', "%,$restaurantId,%")
                            ->orWhere('restaurant_id', 'LIKE', "$restaurantId,%")
                            ->orWhere('restaurant_id', 'LIKE', "%,$restaurantId")
                            ->orWhere('restaurant_id', $restaurantId);
                    })->first();

                    if ($findCommission->commission_type == "percentage") {
                        $orderAmount = Order::where('id', $request->order_id)->first()->original_amount;
                        $commission = ($findCommission->amount / 100) * $orderAmount;
                    } else {
                        $commission = $findCommission->amount;
                    }
                } else {
                    $commission = 0;
                }
            }
            $isCommissionExist = RiderCommissionHistory::where('order_id', $request->order_id)->first();
            if (!$isCommissionExist) {
                RiderCommissionHistory::create([
                    'rider_id' => Auth::guard('rider-api')->user()->id,
                    'order_id' => $request->order_id,
                    'amount' => $commission,
                ]);
            }

            $data['distance'] = $distance;
            $data['commission'] = $commission;

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    /**
     * Show rider commission histories data
     *
     * @method GET /api/rider/commission-histories
     */
    public function getRiderCommissionHistories()
    {
        try {
            $rider = Auth::guard('rider-api')->user();

            $commissionHistories = RiderCommissionHistory::with('order')
                ->where('rider_id', $rider->id)
                ->where('status', '!=', 'pending')
                ->orderBy('id', 'desc')
                ->get();

            $totalCredited = $commissionHistories->where('status', 'credited')->sum('amount');
            $totalPayoutAccepted = $commissionHistories->where('status', 'payout_accepted')->sum('amount');
            $requestedAmount = $commissionHistories->where('status', 'request_to_payout')->sum('amount');

            $todayCount = RiderOrder::where('rider_id', $rider->id)
                ->where('order_status', 'order_delivered')
                ->whereDate('created_at', now()->toDateString())
                ->count();

            $weekCount = RiderOrder::where('rider_id', $rider->id)
                ->where('order_status', 'order_delivered')
                ->whereBetween('created_at', [now()->subDays(7), now()])
                ->count();

            $monthCount = RiderOrder::where('rider_id', $rider->id)
                ->where('order_status', 'order_delivered')
                ->whereBetween('created_at', [now()->subDays(30), now()])
                ->count();

            $return = [
                'data' => [
                    'rider_commission_histories' => $commissionHistories,
                    'totals' => [
                        'total_credited' => number_format($totalCredited, 2),
                        'total_payout_accepted' => number_format($totalPayoutAccepted, 2),
                        'total_remaining_amount' => number_format($totalCredited - $totalPayoutAccepted, 2),
                        'requested_amount' => number_format($requestedAmount, 2),
                    ],
                    'delivery_counts' => [
                        'today' => $todayCount,
                        'week_to_date' => $weekCount,
                        'month_to_date' => $monthCount,
                    ],
                ],
                'type' => 'success'
            ];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }


    /**
     * Handle rider payout request
     *
     * @method POST /api/rider/payout
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRiderPayout(Request $request)
    {
        try {
            $validated = $request->validate([
                'amount' => 'required',
            ]);

            $commissionHistory = RiderCommissionHistory::create([
                'rider_id' => Auth::guard('rider-api')->user()->id,
                'amount' => $validated['amount'],
                'status' => 'request_to_payout',
            ]);
            $return = ['data' => $commissionHistory, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => $e->getMessage()];
            return responseMessage($return);
        }
    }
}
