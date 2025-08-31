<?php

namespace App\Http\Controllers\Seller;

use App\Mail\Seller\FoodPreparationTimeNotification;
use Auth;
use Exception;
use App\Models\User;
use App\Models\Order;
use App\Models\Restaurant;
use App\Services\SmsService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderUpdateNotification;

class SellerOrdersController extends Controller
{
    /**
     * This function is used to get the Index file
     * @method GET /seller/manage-orders
     */

    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $orderNotification = $seller->order_notification;

        $hasNotificationAlert = $seller->unreadNotifications()
            ->where('type', 'App\Notifications\NotifyNewOrder')
            ->exists();

        return view('seller.seller_orders', compact('orderNotification', 'hasNotificationAlert'));
    }

    /**
     * This function is used to return the Datatable of Seller Orders Page
     * @method POST /seller/manage-orders
     * @param Request
     * @return DataTable
     */

    public function indexDatatable(Request $request)
    {
        try {
            //Mark All Order Notifications as Read
            // Auth::guard('seller')->user()->notifications()->where('type', 'App\Notifications\NotifyNewOrder')
            // ->get()->map(function($message){ $message->markAsRead(); });

            //Get All Orders By Restaurant
            $restaurant = Restaurant::select('id')->where('seller_id', Auth::guard('seller')->user()->id)->first();
            $orders = Order::with('customerAddress')->where('restaurant_id', $restaurant['id'])->where('order_status', '!=', '')->latest();
            return \DataTables::of($orders)
                ->addColumn('action', function ($row) {
                    return '<a target="_blank" href="' . route("seller.manage.order", $row['id']) . '"><strong>Edit</strong></a>';
                })
                ->editColumn('order_status', function ($row) {
                    return getOrderStatusWithHtml($row['order_status']);
                })
                ->editColumn('created_at', function ($row) {
                    return date('h:i:s A d-M-Y', strtotime($row['created_at']));
                })
                ->rawColumns(['action', 'order_status'])
                ->make(true);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * This function is used to change seller order notification
     * @method POST /seller/change-order-notification
     * @param Request
     * @return JSON
     */

    public function sellerChangeOrderNotification(Request $request)
    {
        try {
            $seller = Auth::guard('seller')->user();

            $currentOrderStatus = $seller->order_notification;

            $newOrderStatus = $currentOrderStatus == "0" ? "1" : "0";

            $seller->update(['order_notification' => $newOrderStatus]);

        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data, 422);
        }
    }


    /**
     * This function is used to get the Realtime Orders Stream
     * @method POST /seller/new-orders-stream
     * @param Request
     * @return JSON
     */

    public function newOrdersStream(Request $request)
    {
        try {
            $unreadNotifications = Auth::guard('seller')->user()->unreadNotifications()->where('type', 'App\Notifications\NotifyNewOrder')
                ->get();
            $data = ['success' => true, 'data' => $unreadNotifications];
            return response()->json($data);
        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data, 422);
        }
    }

    /**
     * This function is used to mark read notification
     * @method POST /seller/mark-read-notifications
     * @param Request
     * @return JSON
     */

    public function sellerMarkReadNotifications(Request $request)
    {
        try {
            Auth::guard('seller')->user()->notifications()->where('type', 'App\Notifications\NotifyNewOrder')
                ->get()->map(function ($message) {
                    $message->markAsRead();
                });

            return redirect()->back()->with('success', 'Notification alert off');

        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data, 422);
        }
    }

    /**
     * This function is used to manage the Order
     * @method GET /seller/manage-order/
     * @param Order
     * @return Renderable
     */

    public function manageOrder(Order $order)
    {
        $order->load('customerAddress', 'orderItems', 'restaurant');

        //Check if Restaurant is related to user
        if ($order['restaurant']['seller_id'] != Auth::guard('seller')->user()->id) {
            return redirect()->route('seller.manage.orders')->with('error', 'Oops! Order Not Found');
        }

        $userId = $order->customerAddress->userable_id;
        $user = User::find($userId);
        $customer_email = $user->email;

        return view('seller.manage_order', compact('order', 'customer_email', ));
    }

    /**
     * This function is used to change the Order Status
     * @method POST /seller/update-order-status/{order}
     * @param Request, Order
     * @return JSON
     */

    public function updateOrder(Request $request, Order $order)
    {
        try {
            $request->validate([
                'action' => 'required|in:order_processing,order_cancelled',
            ]);
            $orderStatus = ($request->action == 'order_processing') ? 'order_processing' : 'order_cancelled_by_seller';
            $order->update([
                'order_status' => $orderStatus
            ]);

            // send sms 
            $user = $order->userable;
            $message = 'Your Order Status Updated. Current status is ' . displayOrderStatus($order->order_status);
            $recipients = $user->phone;
            $smsService = new SmsService();
            $smsService->sendMessage($message, $recipients);
            Notification::send($order['userable'], new OrderUpdateNotification($order));
            $data = ['success' => true, 'message' => 'Order Status Updated'];
            return response()->json($data);
        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data, 422);
        }
    }

    /**
     * Send a notification email to the customer about the food preparation time.
     *
     * @param \Illuminate\Http\Request $request  The incoming HTTP request containing the delivery time and customer email.
     * @param \App\Models\Order $order  The order instance for which the notification is being sent.
     * @return \Illuminate\Http\RedirectResponse  Redirects back with a success message.
     * @url /seller/orders/{order}/send-food-preparation-time-notification  The URL to which this method is bound.
     * @method POST  This method expects an HTTP POST request.
     */
    public function sendFoodPreparationTimeNotification(Request $request, Order $order)
    {
        $deliveryTime = $request->input('time');
        $customerEmail = $request->input('customer_email');

        Mail::to($customerEmail)->send(new FoodPreparationTimeNotification($order, $deliveryTime));

        return redirect()->back()->with('success', 'Food Preparation Time Notification sent successfully!');
    }



    /**
     * Display a list of orders for deletion.
     *
     * @method GET
     * @url seller/manage-showorders-fordelete
     * @return \Illuminate\View\View The view displaying the list of orders.
     */
    public function showOrderforDelete()
    {
        $sellerId = Auth::guard('seller')->user()->id;
        $restaurantId = Restaurant::where('seller_id', $sellerId)->first()->id;
        $orderList = Order::where('restaurant_id', $restaurantId)->orderBy('id', 'desc')->get();
        return view('seller.delete_order', compact('orderList'));
    }

    /**
     * Delete the specified order.
     *
     * @method GET
     * @url seller/delete-order/{id}
     * This method deletes the specified order by its ID and redirects back to the previous page 
     * with a success message upon successful deletion.
     *
     * @param int $id The ID of the order to be deleted.
     * @return \Illuminate\Http\RedirectResponse Redirects back with a success message.
     */
    public function deleteOrder($id)
    {
        $orderList = Order::findOrFail($id);
        $orderList->delete();
        return redirect()->back()->with('success', 'Item deleted successfully!');
    }

    /**
     * Display the full details of the specified order.
     *
     * @method GET
     * @url seller/order-full-details/{order}
     * This method loads the full details of an order, including customer address, order items, and restaurant,
     * and returns a view displaying those details.
     *
     * @param Order $order The order instance to retrieve full details for.
     * @return \Illuminate\View\View The view displaying the order details.
     */
    public function getOrderFullDetails(Order $order)
    {
        $order->load('customerAddress', 'orderItems', 'restaurant');
        return view('seller.order_full_details', compact('order'));
    }

}