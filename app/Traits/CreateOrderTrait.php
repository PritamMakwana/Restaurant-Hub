<?php

namespace App\Traits;

use Exception;
use App\Models\User;
use App\Facades\Cart;
use App\Models\Admin;
use App\Models\Carts;
use App\Models\Guest;
use App\Models\Order;
use App\Traits\GcAPI;
use App\Models\Seller;
use App\Models\GiftCard;
use App\Models\OrderItem;
use App\Models\Referrals;
use App\Models\Restaurant;
use Illuminate\Support\Str;
use App\Models\UserGiftCard;
use App\Models\UserReferral;
use App\Traits\CheckoutTrait;
use App\Models\CustomerAddress;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Notifications\NotifyNewOrder;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\POSOrderUpdateNotification;
use charlieuki\ReceiptPrinter\ReceiptPrinter as ReceiptPrinter;


trait CreateOrderTrait
{
    use CheckoutTrait, GcAPI;

    /**
     * This function is used to save the Order Details
     */

    public function saveAllOrderDetails($request, $onlinePayment = false)
    {
        try {

            $originalDate = $request->order_date;
            $deliveryDate = date("Y-m-d", strtotime($originalDate));
            $restaurantId = Cart::content()->first()->restaurant_id;

            DB::beginTransaction();

            $cart = Carts::with('cartItems')->where('cart_token', Cart::getCartToken())->first();
            $grandTotalAmount = $cart->grand_total;

            // this not use only gift functionality
            $currentUserGiftCardAmount = NULL;
            if ($request->has('gift_card_number')) {
                $giftCard = GiftCard::where('gift_card_number', $request->gift_card_number)->first();
                if ($giftCard != null) {
                    $userGiftCard = UserGiftCard::where('shared_user_id', Auth::user()->id)->where('gift_card_id', $giftCard->id)->first();
                    $currentUserGiftCardAmount = $userGiftCard->amount;
                }
                if (isset($userGiftCard) && $userGiftCard != null && $userGiftCard->amount != 0) {
                    if ($userGiftCard->amount > $cart->grand_total) {
                        $remainingGiftCardAmount = $userGiftCard->amount - $cart->grand_total;
                        $userGiftCard->update(['amount' => $remainingGiftCardAmount]);
                        $grandTotalAmount = 0.00;
                    } else {
                        $grandTotalAmount = $cart->grand_total - $userGiftCard->amount;
                        $userGiftCard->update(['amount' => '0.00']);
                    }
                }
            }

            $orderDetails = [
                'restaurant_id' => $restaurantId,
                'gift_card_amount' => $currentUserGiftCardAmount ?? NULL,
                'customer_address_id' => $request->customer_address,
                'order_type' => $request->opt_order,
                'notes' => $request->notes,
                'payment_method' => $this->getPaymentMethodUsingPaymentType($request->payment_method),
                'payment_type' => $request->payment_method,
                'currency' => 'EUR',
                'amount' => $grandTotalAmount ?? 0,
                'original_amount' => Cart::subtotal(),
                'tax' => Cart::tax(),
                'order_number' => $this->createOrderNumber(),
                'order_date' => now(),
                'delivery_date' => $deliveryDate,
                'order_time' => $request->delivery_time ?? $request->delivery_time_stripe,
                'coupon_discount_amount' => $cart->coupon_amount,
                'order_type_discount_amount' => $cart->discount_amount,
                'delivery_charge' => $cart->delivery_charges ?? 0,
            ];

            $this->addReferralCommission(Auth::user()->id, $grandTotalAmount);


            if ($request->payment_method == 'cod') {
                $orderDetails['order_status'] = 'order_placed';
            } else {
                $orderDetails['order_status'] = 'order_pending';
            }

            if ($request->opt_order == 'is_takeaway') {
                $orderDetails['pickup_date'] = $deliveryDate;
            } elseif ($request->opt_order == 'is_delivery') {
                $orderDetails['delivery_date'] = $deliveryDate;
            }
            $order = $this->saveOrderDetails($orderDetails);

            // Set Order Number In Session
            session()->put('current_order_number', $order['order_number']);

            $this->saveOrderItems($order['id']);

            DB::commit();
            //GC API
            $cartItems = Cart::content()->toArray();
            $customerAddress = CustomerAddress::findOrFail($request->customer_address);

            $totalAmount = $grandTotalAmount;
            $lastOrder = Order::latest()->first();

            //POS Data
            $orderDetails = json_encode([
                'cartItems' => $cartItems,
                'resturantId' => $restaurantId,
                'payment_type' => 'cod',
                'orderId' => $order['id'],
                'customerName' => $customerAddress['name'],
                'customerAddress' => $customerAddress['address_register'],
                'customerCity' => $customerAddress['city_register'],
                'customerPostcode' => $customerAddress['postcode_register'],
                'customerPhoneNumber' => $customerAddress['phone_number'],
                'cartItemTotal' => $totalAmount,
                'lastOrderId' => $lastOrder['order_number'],
            ]);
            \Log::info($orderDetails);
            return $order;
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }



    /**
     * This function is used to save the Order Details API
     */

    public function saveAllOrderDetailsApi($request, $cartToken, $onlinePayment = false)
    {
        try {
            $restaurantDetails = $this->getCartItemsRestaurantDetails($cartToken);
            $cart = Carts::where('cart_token', $cartToken)->first();
            DB::beginTransaction();

            $restaurant = Restaurant::where('id', $restaurantDetails['restaurant_id'])->first();
            $discountAmount = 0;
            if ($restaurant->takeaway_discount_percentage != '' && $restaurant->takeaway_discount_percentage != NULL && $request->opt_order == 'is_takeaway') {
                $discountAmount = ($cart->sub_total * (float) $restaurant->takeaway_discount_percentage) / 100;
            }
            if ($restaurant->delivery_discount_percentage != '' && $restaurant->delivery_discount_percentage != NULL && $request->opt_order == 'is_delivery') {
                $discountAmount = ($cart->sub_total * (float) $restaurant->delivery_discount_percentage) / 100;
            }
            $giftCard = GiftCard::where('gift_card_number', $cart->gift_card_number)->first();
         
            if ($giftCard) {
                $remainingGiftCardAmount =  (float)$giftCard->amount - (float)$cart->gift_card_amount;
                $status = '1';
                if($remainingGiftCardAmount <= 0) {
                    $status = '0';
                }
                $giftCard->update([
                    'amount' => $remainingGiftCardAmount,
                    'status' => $status
                ]);
            }
            $orderDetails = [
                'restaurant_id' => $restaurantDetails['restaurant_id'],
                'customer_address_id' => $request->customer_address,
                'order_status' => 'order_placed',
                'order_type' => $request->opt_order,
                'notes' => $request->notes,
                'payment_method' => $this->getPaymentMethodUsingPaymentType($request->payment_method),
                'payment_type' => $this->getPaymentMethodUsingPaymentType($request->payment_method) == 'cash' ? 'cod' : $request->payment_method,
                'currency' => 'EUR',
                'amount' => $cart->grand_total - $discountAmount + $request->delivery_charge ?? 0,
                'original_amount' => $cart->sub_total,
                'tax' => $cart->cart_tax,
                'order_number' => $this->createOrderNumber(),
                'order_date' => now(),
                'order_time' => $request->delivery_time,
                'coupon_discount_amount' => $cart->coupon_amount,
                'order_type_discount_amount' => $discountAmount,
                'gift_card_amount' => $cart->gift_card_amount ?? 0,
                'delivery_charge' => $request->delivery_charge ?? 0,
                'transaction_id' =>  $request->payment_id ?? NULL, 
            ];
          
            $this->addReferralCommission(auth()->guard('api')->user()->id, $cart->grand_total - $discountAmount);
            
            if ($request->opt_order == 'is_takeaway') {
                $orderDetails['pickup_date'] = $request->order_date;
            } elseif ($request->opt_order == 'is_delivery') {
                $orderDetails['delivery_date'] = $request->order_date;
            }
            $order = $this->saveOrderDetails($orderDetails);
            
            // Set Order Number In Session
            session()->put('current_order_number', $order['order_number']);
            $this->saveOrderItems($order['id'], $cartToken);
            DB::commit();
            //GC API
            $cartItems = $cart->cartItems()->get();
            $customerAddress = CustomerAddress::findOrFail($request->customer_address);
            $lastOrder = Order::latest()->first();
            $totalAmount = (session('couponDiscountPercent')) ? round($cart->sub_total * ((100 - session('couponDiscountPercent')) / 100), 2) : $cart->sub_total;
            $lastOrder = Order::latest()->first();

            //POS Data
            $orderDetails = json_encode([
                'cartItems' => $cartItems,
                'resturantId' => $restaurantDetails['restaurant_id'],
                'payment_type' => 'cod',
                'orderId' => $order['id'],
                'customerName' => $customerAddress['name'],
                'customerAddress' => $customerAddress['address_register'],
                'customerCity' => $customerAddress['city_register'],
                'customerPostcode' => $customerAddress['postcode_register'],
                'customerPhoneNumber' => $customerAddress['phone_number'],
                'cartItemTotal' => $totalAmount,
                'lastOrderId' => $lastOrder['order_number'],
            ]);
           
            return $order;
        } catch (Exception $e) {
            DB::rollBack();
            errorMessageDetail($e);
            $return = ['data' => $e->getMessage(), 'type' => 'success'];
            return responseMessage($return);
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to save the Order Items
     */

    public function saveOrderDetails($orderDetails)
    {
        try {
            // return $orderDetails;
            // die;
            if (auth()->guard('guest')->check()) {
                return auth()->guard('guest')->user()->customerOrders()->create($orderDetails);
            }
            if (auth()->guard('web')->check()) {
                return auth()->guard('web')->user()->customerOrders()->create($orderDetails);
            }
            if (auth()->guard('api')->check()) {
                return auth()->guard('api')->user()->customerOrders()->create($orderDetails);
            }
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to save the Order Items
     */

    public function saveOrderItems($orderId, $cartToken = null)
    {
        try {
           
            $cartItems = null;
            if ($cartToken != null) {
                $carts = Carts::with('cartItems')->where('cart_token', $cartToken)->first();
                $cartItems = $carts->cartItems->toArray();
            } else {
                $cartItems = Cart::content()->toArray();
            }
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $orderId,
                    'product_id' => $cartItem['product_id'],
                    'productname' => $cartItem['product_name'],
                    'productcode' => $cartItem['product_id'],
                    'productsaus' => $cartItem['product_saus'],
                    'productsize' => $cartItem['product_size'],
                    'qty' => $cartItem['quantity'],
                    'price' => $cartItem['sub_total'],
                ]);
            }
            return true;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to validate the Order
     * It checks for Minimum Order Value, If Store Is Open, If Orderable On Postcode
     */

    public function validateOrder($type, $customerAddressId = null, $cartToken = null)
    {
        if ($type == 'is_delivery') {
            return $this->vlaidateDeliveryOrders($type, $customerAddressId, $cartToken);
        }

        if ($type == 'is_takeaway') {
            $restaurantDetails = $this->getCartItemsRestaurantDetails($cartToken);
            if (!$this->checkIfRestaurantOpen($restaurantDetails['restaurant_id'])) {
                throw new Exception('Restaurant Is Closed!');
            }
        }
    }

    /**
     * This function is used to validate the Delivery Orders
     */

    public function vlaidateDeliveryOrders($type, $customerAddressId, $cartToken)
    {

        $restaurantDetails = $this->getCartItemsRestaurantDetails($cartToken);
        $customerAddress = CustomerAddress::find($customerAddressId);
        $ifDeliveryAvailable = $this->checkIfOrderDeliveryAvailableOnPostcode($restaurantDetails['restaurant_id'], $customerAddress['postcode_register']);
        if (!$ifDeliveryAvailable) {
            return ['success' => false, 'message' => 'Delivery Not Available On Your Postcode'];
        }

        $minimumOrderValue = $this->checkMinimumOrderValue($type, $customerAddressId, $cartToken);
        if ($minimumOrderValue['success'] != true) {
            return ['success' => false, 'minOrder' => $minimumOrderValue['min_order_value'], 'message' => 'Minimum Order Value Is: ' . $minimumOrderValue['min_order_value']];
        }

        if (!$this->checkIfRestaurantOpen($restaurantDetails['restaurant_id'])) {
            return ['success' => false, 'message' => 'Store Is Closed'];
        }

        return ['success' => true, 'minOrder' => $minimumOrderValue['min_order_value'], 'message' => 'Minimum Order Value Is: ' . $minimumOrderValue['min_order_value']];
    }

    /**
     * This function is used to get the Order Number
     * @return String
     */

    public function createOrderNumber()
    {
        return date('d-m-y') . '-' . strtoupper(bin2hex(random_bytes(5)));
    }

    /**
     * This function is used to send the Order Notifications
     * It sends the E-mail Notifications yet
     * @param Order
     */

    public function sendOrderNotifications($order)
    {
        $order = Order::with('orderItems')->where('id', $order['id'])->first();
        $types = $this->getNotificationUserTypes();
        foreach ($types as $type) {
            switch ($type) {
                case "user":
                    $user = User::find($order['userable_id']);
                    $user->notify(new NotifyNewOrder($order));
                    Notification::send($user, new NewOrderNotification($order));
                    break;
                case "guest":
                    $user = Guest::find($order['userable_id']);
                    $user->notify(new NotifyNewOrder($order));
                    Notification::send($user, new NewOrderNotification($order));
                    break;
                case "seller":
                    $restaurant = Restaurant::find($order['restaurant_id']);
                    $user = Seller::find($restaurant['seller_id']);
                    $user->notify(new NotifyNewOrder($order));
                    Notification::send($user, new NewOrderNotification($order));
                    break;
                case "admin":
                    $user = Admin::first();
                    $user->notify(new NotifyNewOrder($order));
                    Notification::send($user, new NewOrderNotification($order));
                    break;
            }
        }
    }

    /**
     * This function is used to initiate the GcOrder
     */
    public function gcInitiate($cartItems, $totalAmount, $order, $customerAddress, $restaurantDetails, $lastOrderId)
    {
        $this->GcApi_Init();
        foreach ($cartItems as $cartItem) {
            $this->GcApi_setOrderContent($cartItem['qty'] / 2, $cartItem['name'], $cartItem['price']);
        }
        $this->GcApi_setResId($restaurantDetails['restaurant_id']);

        $this->GcApi_setOrderId($order['id']);
        $this->GcApi_setTotalFees('0.00');
        $this->GcApi_setSubTotal('0.00');
        $this->GcApi_setFee('0.00');
        $this->GcApi_setDiscountAmt('0.00');
        $this->GcApi_setDiscountTaxes('0.00');
        $this->GcApi_setDeliveryCharges('0.00');
        $this->GcApi_setDeliveryTaxes('0.00');
        $this->GcApi_setExtraFeeAmt('0.00');
        $this->GcApi_setTotalTaxes('0.00');
        $this->GcApi_setTotal($totalAmount);
        $this->GcApi_setVerifyType('');
        $this->GcApi_setPaymentStatus('');

        $this->GcApi_setCustName($customerAddress['name']);
        $this->GcApi_setCustInfo($customerAddress['address_register'] . ', ' . $customerAddress['city_register'] . ', ' . $customerAddress['postcode_register']);
        $this->GcApi_setCustPhone($customerAddress['phone_number']);
        $this->GcApi_setRequestTime(date('H:i d-m-Y'));

        $this->GcApi_setPreviousOrder($lastOrderId);

        $this->GcApi_setPaymentInfo($order['payment_type'] . ':');
        $this->GcApi_setPaymentCash('');
        $this->GcApi_setComment('');

        echo ($this->GcApi_getOrder());
    }

    /**
     * This function is used to send the POS order update notification
     * @param Order
     * @return Void
     */

    public function sendPOSOrderNotification($order)
    {
        $types = $this->getNotificationUserTypes();
        foreach ($types as $type) {
            switch ($type) {
                case "user":
                    $user = User::find($order['userable_id']);
                    Notification::send($user, new POSOrderUpdateNotification($order));
                    break;
                case "guest":
                    $user = Guest::find($order['userable_id']);
                    Notification::send($user, new POSOrderUpdateNotification($order));
                    break;
                case "seller":
                    $restaurant = Restaurant::find($order['restaurant_id']);
                    $user = Seller::find($restaurant['seller_id']);
                    Notification::send($user, new POSOrderUpdateNotification($order));
                    break;
                case "admin":
                    $user = Admin::first();
                    Notification::send($user, new POSOrderUpdateNotification($order));
                    break;
            }
        }
    }

    /**
     * This function returns the notification types
     * e.g types of users to send the notifications
     */

    public function getNotificationUserTypes()
    {
        if (auth()->guard('web')->check()) {
            return ['user', 'seller', 'admin'];
        } elseif (auth()->guard('guest')->check()) {
            return ['guest', 'seller', 'admin'];
        } elseif (auth()->guard('api')->check()) {
            return ['user', 'seller', 'admin'];
        } else {
            throw new Exception('Something Went Wrong!');
        }
    }

    /**
     * This method gets the payment method by payment type
     */

    public function getPaymentMethodUsingPaymentType($type)
    {
        if ($type === 'mp') {
            return 'online';
        }

        if ($type === 'bc') {
            return 'online';
        }

        if ($type === 'sp') {
            return 'online';
        }

        if ($type === 'cod') {
            return 'cash';
        }

        if ($type === 'cp') {
            return 'cash';
        }
    }

    /**
     * This function is used to generate receipt printer
     * 
     * @param String $sellerId
     */

    public function generateReceipt($sellerId)
    {

        $mid = rand(99999999, 10000000000);
        $restaurant = Restaurant::where('seller_id', $sellerId)->first();
        $storeName = $restaurant->restaurantname;
        $storeAddress = $restaurant->address;
        $storePostcode = $restaurant->postcode;
        $storeCity = $restaurant->city;
        $storeBtw = $restaurant->btw;
        $storePhone = $restaurant->phone;
        $storeEmail = $restaurant->email;
        $storeWebsite = $restaurant->website;


        $printer = new ReceiptPrinter;
        $printer->init(
            getConfig('connector_type_' . $sellerId),
            getConfig('connector_descriptor_' . $sellerId)
        );
        $printer->setStore($mid, $storeName, $storeAddress, $storePostcode, $storeCity, $storeBtw, $storePhone, $storeEmail, $storeWebsite);
        $cartItems = Cart::content()->toArray();

        foreach ($cartItems as $item) {
            $printer->addItem(
                $item['name'],
                $item['qty'],
                $item['price']
            );
        }

        $printer->setTax(Cart::tax());

        $printer->calculateSubTotal();
        $printer->calculateGrandTotal();


        $transaction_id = Str::random(10);
        $printer->setTransactionID($transaction_id);

        $printer->setQRcode([
            'tid' => $transaction_id,
        ]);

        $printer->printReceipt();

        $printer->close();
    }


    /** add referral commission amount if the order's user has any referral code  */

    private function addReferralCommission($userId, $grandTotalAmount)
    {

        $referral = Referrals::first();
        $commissionRate = $referral->commission_rate ?? 0;
        if ($commissionRate > 0) {
            $user_referral = UserReferral::where('user_id', $userId)->first();
            if (!empty($user_referral->referred_by)) {
                $commissionAmount = ($grandTotalAmount * $commissionRate) / 100;
                UserReferral::where('user_id', $userId)->increment('commission_amount', $commissionAmount);
            }
        }
    }
}
