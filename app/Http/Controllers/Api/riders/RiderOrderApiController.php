<?php

namespace App\Http\Controllers\Api\riders;

use App\Events\FCMNotificationEvents;
use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Models\Rider;
use App\Models\RiderCommissionHistory;
use App\Models\RiderOrder;
use App\Models\RiderRestaurantCommission;
use App\Traits\SellerWalletTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


/*  
   This controller is responsible for dealing with orders for riders.
  */

class RiderOrderApiController extends Controller
{
    use SellerWalletTrait;
    protected $rider;


    /** Define constructor method to get rider from auth*/
    public function __construct()
    {
        $this->rider = Auth::guard('rider-api')->user();
    }



    /** Get all the orders which have
     * @method GET /api/rider/orders
     * @return ResponseJson
     */
    public function getOrders(Request $request)
    {
        try {

            if ($request->order_status) {
                $orders = $this->getPickOrders($request);
                $key = $request->order_status;
                $data = [$key => $orders];
            } else {
                $orders = Order::with('orderItems', 'restaurant', 'customerAddress')
                    ->where('order_status', 'order_processing')
                    ->where('order_type', '!=', 'is_takeaway')
                    ->orderBy('id', 'desc')
                    ->get();

                $filteredOrders = $orders->filter(function ($order) {
                    if ($order->payment_type == 'cod') {
                        return $this->rider->riderWallet->balance >= $order->original_amount;
                    }
                    return true;
                });
                $reindexedOrders = $filteredOrders->values();
                $data = [
                    'orders' => $reindexedOrders,
                ];
            }
            $data['commission_type'] = $this->rider->commission_type;
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }


    /** Get all the orders which have status  
     * @method POST /api/rider/change-order-status
     * @return ResponseJson
     */
    public function ChangeOrderStatus(Request $request)
    {

        try {

            $order = Order::find($request->order_id);

            $order->update(['order_status' => $request->order_status]);

            $order->riderOrders()->updateOrCreate(
                ['rider_id' => $this->rider->id],
                ['order_status' => $request->order_status]
            );

            if ($request->order_status == 'order_delivered') {
                $commission = RiderRestaurantCommission::where('restaurant_id', $order->restaurant_id)->first();
                RiderCommissionHistory::where('order_id', $order->id)->update([
                    'status' => 'credited',
                ]);
                if ($commission) {
                    $order->riderOrders()->update(
                        ['commission_amount' => $commission->amount]
                    );
                }

                if ($order->payment_type == 'cod') {
                    $this->transferRiderAmountCodeOrder($order);
                }

                $user = $order->userable();

                // if ($user) {
                // send notification 
                event(new FCMNotificationEvents($user, "Restaurant.be Food Order", "Your Order Successful", ['order_number' => $order['order_number'], 'amount' => $order['amount']]));
                // }
                //send notification to the rider
                // $riderOrders = $order->riderOrders;

                // if ($riderOrders) {
                //     foreach ($riderOrders as $riderOrder) {
                //         $rider = $riderOrder->rider;
                //         event(new FCMNotificationEvents($rider, "Restaurant.be Food Order", "Your have an order to deliver. Please Login and Check the order", ['order_number' => $order['order_number']]));
                //     }
                // }
            }
            $customStatus = ucwords(str_replace('_', ' ', $order->order_status));

            $orderStatusSuccess = [
                'message' => $customStatus,
            ];
            $return = ['data' => $orderStatusSuccess, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /** Get all [ picked_up or delivered ] orders  
     * @method GET /api/rider/orders
     * @return ResponseJson
     */
    private function getPickOrders($request)
    {

        try {
            $orders = RiderOrder::where('rider_id', $this->rider->id)
                ->where('order_status', $request->order_status)
                ->with('order.orderItems', 'order.restaurant', 'order.customerAddress', 'order.orderItems.product')
                ->orderBy('id', 'desc')
                ->get();
            return $orders;
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /** Get all the orders which have
     * @method GET /api/rider/total-earning
     * @return ResponseJson
     */
    public function totalEarning()
    {
        try {
            $commissionAmount = RiderOrder::where('rider_id', $this->rider->id)->where('order_status', 'order_delivered')->sum('commission_amount');
            $return = ['data' => ['total_earning' => $commissionAmount], 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }



    /** 
     * transfer amount from rider wallet
     */
    private function transferRiderAmountCodeOrder($order)
    {

        $this->rider->riderWallet->decrement('balance', $order->original_amount);

        $updatedBalance = $this->rider->riderWallet->balance;

        $transactionId = bin2hex(random_bytes(10));

        $this->rider->riderWallet->riderWalletTransactions()->create([
            'rider_id' => $this->rider->id,
            'transaction_id' => $transactionId,
            'amount' => $order->original_amount,
            'current_amount' => $updatedBalance,
            'type' => 'debit',
            'mode' => 'online',
            'status' => 'deducted'
        ]);

        // create or update seller wallet and transaction 
        $seller = $order->restaurant->sellers;
        $this->createOrUpdateWallet($seller, $order, $this->rider->id);
    }
}
