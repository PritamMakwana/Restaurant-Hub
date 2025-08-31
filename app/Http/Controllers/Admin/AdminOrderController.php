<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\User;
use App\Models\Order;
use App\Models\Seller;
use App\Models\Restaurant;
use App\Services\SmsService;
use Illuminate\Http\Request;
use App\Traits\ComissionTrait;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderNotificationMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderUpdateNotification;


class AdminOrderController extends Controller
{

    use ComissionTrait;

    /**
     * This function is used to get the Index file
     * @method GET /admin/manage-orders
     */

    public function index()
    {
        $admin = Auth::guard('admin')->user();
        $orderNotification = $admin->order_notification;
        $hasNotificationAlert = $admin->unreadNotifications()
            ->where('type', 'App\Notifications\NotifyNewOrder')
            ->exists();
        $totalComission = $this->getTotalAdminComission();
        $sellers = Seller::select('id', 'name')->get();
        $restaurants = Restaurant::select('id', 'restaurantname')->get();
        return view('admin.admindashboard.all_orders', compact('sellers', 'restaurants', 'totalComission', 'orderNotification', 'hasNotificationAlert'));
    }


    public function showOrderforDelete()
    {
        $admin = Auth::guard('admin')->user();
        $orderList = Order::with('userable')->orderBy('id', 'desc')->get();

        return view('admin.admindashboard.delete_order', compact('orderList'));

    }// End method

    public function manageDeleteOrder($id)
    {
        $orderList = Order::findOrFail($id);
        $orderList->delete();

        // Redirect back to the previous page
        return redirect()->back()->with('success', 'Item deleted successfully!');
    }


    /**
     * Display the full details of the specified order.
     *
     * @method GET
     * @url  admin/order-full-details/{order}
     * This method loads the full details of an order, including customer address, order items, and restaurant, 
     * and returns a view displaying those details.
     *
     * @param Order $order The order instance to retrieve full details for.
     * @return \Illuminate\View\View The view displaying the order details.
     */
    public function getOrderFullDetails(Order $order)
    {
        $order->load('customerAddress', 'orderItems', 'restaurant');
        return view('admin.admindashboard.order_full_details', compact('order'));
    }

    /**
     * This function is used to return the Datatable of Seller Orders Page
     * @method POST /admin/manage-orders
     * @param Request
     * @return DataTable
     */

    public function indexDatatable(Request $request)
    {
        try {

            //Sorting
            $orders = $this->getSortedOrders($request);

            return DataTables::of($orders->latest())
                ->addColumn('action', function ($row) {
                    return '<a class="h4" title="View Order" target="_blank" href="' . route("admin.manage.order", $row['id']) . '"><strong><i class="fa fa-edit"></i></strong></a>';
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
     * This function is used to get the Total Comission
     * @param Request
     * @return JSON
     */

    public function getComissionByFilters(Request $request)
    {
        try {
            $request->validate([
                'filters' => 'required',
            ]);
            $orders = Order::all();
            //Sorting
            $orders = $this->getSortedOrders($request->filters);
            $data = ['success' => true, 'comission' => $this->calculateComission($orders->get())];
            return response()->json($data);
        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data);
        }
    }

    /**
     * This function is used to return the Sorted Orders
     * @param Filters
     * @return Orders
     */

    public function getSortedOrders($request)
    {
        $orders = Order::with([
            'customerAddress',
            'restaurant',
            'restaurant.sellers:id,name,phone'
        ])->whereIn('order_status', getStatuses());


        if (!empty($request->filters['seller_sorting'])) {
            $sellerRestaurant = Restaurant::select('id')->where('seller_id', $request->filters['seller_sorting'])->first();
            $orders->where('restaurant_id', $sellerRestaurant['id']);
        }
        if (!empty($request->filters['restaurant_sorting'])) {
            $orders->where('restaurant_id', $request->filters['restaurant_sorting']);
        }
        if (!empty($request->filters['day_sorting'])) {
            switch ($request->filters['day_sorting']) {
                case "daily":
                    $orders->whereDate('created_at', now()->subDays(1)->endOfDay());
                    break;
                case "weekly":
                    $orders->whereDate('created_at', now()->subDays(7)->endOfDay());
                    break;
                case "monthly":
                    $orders->whereDate('created_at', now()->subDays(30)->endOfDay());
                    break;
            }
        }
        if (!empty($request->date_range)) {
            $orders->whereBetween(DB::raw('DATE(created_at)'), array($request->date_range['start_date'], $request->date_range['end_date']));
        }

        return $orders;
    }


    /**
     * This function is used to change admin order notification
     * @method POST /admin/change-order-notification
     * @param Request
     * @return JSON
     */

    public function adminChangeOrderNotification(Request $request)
    {
        try {
            $admin = Auth::guard('admin')->user();

            $currentOrderStatus = $admin->order_notification;

            $newOrderStatus = $currentOrderStatus == "0" ? "1" : "0";

            $admin->update(['order_notification' => $newOrderStatus]);
        } catch (Exception $e) {
            $data = ['success' => false, 'message' => $e->getMessage()];
            return response()->json($data, 422);
        }
    }

    /**
     * This function is used to get the Realtime Orders Stream
     * @method POST /admin/new-orders-stream
     * @param Request
     * @return JSON
     */

    public function newOrdersStream(Request $request)
    {
        try {
            $unreadNotifications = Auth::guard('admin')->user()->unreadNotifications()->where('type', 'App\Notifications\NotifyNewOrder')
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
     * @method POST /admin/mark-read-notifications
     * @param Request
     * @return JSON
     */

    public function adminMarkReadNotifications(Request $request)
    {
        try {
            Auth::guard('admin')->user()->notifications()->where('type', 'App\Notifications\NotifyNewOrder')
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
     * @method GET /admin/manage-order/
     * @param Order
     * @return Renderable
     */

    public function manageOrder(Order $order)
    {
        $order->load('customerAddress', 'orderItems', 'restaurant');

        $userId = $order->customerAddress->userable_id;
        $user = User::find($userId);
        $customer_email = $user->email;

        return view('admin.admindashboard.manage_order', compact('order', 'customer_email'));
    }

    /**
     * This function is used to change the Order Status
     * @method POST /admin/update-order-status/{order}
     * @param Request, Order
     * @return JSON
     */

    public function updateOrder(Request $request, Order $order)
    {
        try {
            $request->validate([
                'action' => 'required|in:order_processing,order_cancelled',
            ]);
            $orderStatus = ($request->action == 'order_processing') ? 'order_processing' : 'order_cancelled_by_admin';
            $order->update([
                'order_status' => $orderStatus,
            ]);
            $order = Order::with('userable')->find($order['id']);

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
     * @url /admin/orders/{order}/send-food-preparation-time-notification  The URL to which this method is bound.
     * @method POST  This method expects an HTTP POST request.
     */
    public function sendFoodPreparationTimeNotification(Request $request, Order $order)
    {
        $deliveryTime = $request->input('time');
        $customerEmail = $request->input('customer_email');

        Mail::to($customerEmail)->send(new OrderNotificationMail($order, $deliveryTime));

        return redirect()->back()->with('success', 'Food Preparation Time Notification sent successfully!');
    }

}
