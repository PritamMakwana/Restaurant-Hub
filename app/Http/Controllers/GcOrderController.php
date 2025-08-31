<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\GcPrintermanage;
use App\Models\CustomerAddress;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\User;
use App\Notifications\POSOrderUpdateNotification;
use App\Models\Order;
use App\Services\SmsService;
use App\Traits\GcAPI;
use App\Models\Admin;

class GcOrderController extends Controller
{
	 use GcAPI;
    public function getOrder(Request $request)
	{
		$Setting=$this->getParameter();
		$cUserAgent=strtolower($Setting['UserAgent']);
		$sUserAgent=strtolower($request->userAgent());
		if(($sUserAgent=='')||(strlen($sUserAgent)<strlen($cUserAgent))||(strncasecmp($sUserAgent,$cUserAgent,strlen($cUserAgent))!=0))
		{
			return 'e';
		}
		$ret=$this->is_valid_printer($request,$Setting['username'],$Setting['password']);

		if($ret!=='0'){
			return $ret;
		}
		$orders=array();
		$storeId=$request->has('a') ? $request->get('a') : '';
		$orders = $this->goodcom_newOrder($storeId);
		if(empty($orders)  || (count($orders)<1)){
			return '0';
		}
		$order=$orders[0];
		$this->GcApi_Init();
		$cartItems=$order['orderItems'];
	
		//return ($order);
		if(!empty($cartItems)){
			foreach ($cartItems as $cartItem) {
				$this->GcApi_setOrderContent($cartItem['qty'], $cartItem['productname'], $this->GcApi_formatAmt($cartItem['price'],''));
			}
		}
        $this->GcApi_setResId($order['restaurant_id']);
		if($order['order_type']=='is_delivery'){
			
			$orderDate = $order['order_time'].' '.date("d-m-Y", strtotime($order['delivery_date']));
			$this->GcApi_setDeliveryType('1');
		}
		else{
			$orderDate = $order['order_time'].' '.date("d-m-Y", strtotime($order['pickup_date']));
			$this->GcApi_setDeliveryType('2');
		}
        
        $this->GcApi_setOrderId($order['order_number']);
//        $this->GcApi_setTotalFees('0.00');
//        $this->GcApi_setSubTotal('0.00');
//        $this->GcApi_setFee('0.00');
//        $this->GcApi_setDiscountAmt('0.00');
          $this->GcApi_setDiscountAmt($order['order_type_discount_amount']);
//        $this->GcApi_setDiscountTaxes('0.00');
//        $this->GcApi_setDeliveryCharges('0.00');
//        $this->GcApi_setDeliveryTaxes('0.00');
        $this->GcApi_setExtraFeeAmt('0.00');
//        $this->GcApi_setTotalTaxes('0.00');
        $this->GcApi_setTotal($order['original_amount']);
        $this->GcApi_setVerifyType('');
        $this->GcApi_setPaymentStatus('');
        
		$customerAddress = CustomerAddress::findOrFail($order['customer_address_id']);
		if(!empty($customerAddress)){
        	$this->GcApi_setCustName($customerAddress['name']);
			$this->GcApi_setCustInfo($customerAddress['address_register'] . ', ' . $customerAddress['city_register'] . ', ' . $customerAddress['postcode_register']);
			$this->GcApi_setCustPhone($customerAddress['phone_number']);
		}
        $this->GcApi_setRequestTime($orderDate);
        
        $this->GcApi_setPreviousOrder($order['orderId']);
        
        $this->GcApi_setPaymentInfo($order['payment_type'] );
        $this->GcApi_setPaymentCash($order['payment_method']);
        $this->GcApi_setComment($order['notes']);

        return $this->GcApi_getOrder();
	}
    public function callback(Request $request)
	{
		$Setting=$this->getParameter();
		$cUserAgent=strtolower($Setting['UserAgent']);
		$sUserAgent=strtolower($request->userAgent());
		if(($sUserAgent=='')||(strlen($sUserAgent)<strlen($cUserAgent))||(strncasecmp($sUserAgent,$cUserAgent,strlen($cUserAgent))!=0))
		{
			return 	response('e', 400);
		}
		$ret=$this->is_valid_printer($request,$Setting['username'],$Setting['password']);

		if($ret!=='0'){
			return 	response($ret, 400);
		}
		$orderStatus=$this->is_callback($request);
		if(empty($orderStatus)){
			return 	response('c', 400);
		}

		$order_id = $request->has('o') ? $request->get('o') : '';
	    $orderStatus=strtolower($_GET['ak']);
		$orderReason=$request->has('m') ? $request->get('m') : '';
		$orderTime=$request->has('dt') ? $request->get('dt') : '';
		$orderDate=$request->has('dd') ? $request->get('dd') : '';
		$store_id=$request->has('a') ? $request->get('a') : '';
		return $this->goodcom_callbackorder($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason);
	
	}
		public function is_valid_printer(Request $request,$defaultcount,$defaultpwd){
			$user = $request->has('u') ? $request->get('u') : '0';
			$pwd= $request->has('p') ? $request->get('p') : '0';
			$cur= $request->has('cur') ? $request->get('cur') : '0';
			if($cur==='0'){
				return 'a';
			}
			if($defaultcount !== $user ){
				 return 'b';
			}
			$password=strtolower($pwd);
			if(strlen($password)<30){
				return 'c';
			}
			$str=$cur.$defaultpwd.$defaultcount;
			$pwd=strtolower(md5($str));
			if(strpos($pwd,$password)===false){
				return 'd';
			}
			return '0';
		}
		public function is_callback(Request $request){
			if(($request->has('ak'))
				&&($request->has('o'))
				&&($request->has('m'))
				&&($request->has('dt'))
				&&($request->has('dd'))
			){
				$ak = strtolower($request->get('ak')); 	//accepted/rejected
				if(in_array($ak,array('accepted', 'rejected'))){
					return $ak;
				}else{
					return false;
				}

			}
			if($request->has('ak')){
				if($request->get('ak')=='submit'){
					return 'submit';
				}
			}
			return false;
		}
		
		public function goodcom_callbackorder($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason)
		{
			   $return = $this->goodcom_api_updateorderstatus($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason );
			   if($return!='err'){
					$ret=1;
					$orders = $this->goodcom_newOrder($store_id);
					if(empty($orders)  || (count($orders)<1)){
						$ret=0;
					}

					if($ret!=0){
						return response($return, 200)->header('More-orders', '1');
					}
					return response($return, 200);
			   }

			  return response($return, 400);
		}
		function goodcom_newOrder($store_id)
		{
			$orders=array();
			if($store_id!==''){
				$orders =  Order::with('orderItems')->where('restaurant_id', $store_id)->where('order_status','order_placed')->limit(1)->get();			
			}
			else{
				$orders =  Order::with('orderItems')->where('order_status','order_placed')->limit(1)->get();	
			}
			return $orders;
		}
		function goodcom_api_updateorderstatus($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason){
			$ret='err';
			if(!in_array($orderStatus, array('rejected', 'accepted'))){
				return $ret;
			}
			$order_status=0;

			if( empty($order_id)){
				return $ret;
			}
			if(isset($_GET['submit'])){
				$orderStatus='completed';
			}
			try { 
 				$ret=$this->goodcom_order_set($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason);
			} catch (Exception $exp) { 
				$ret='err';
			} 
			return $ret;
		}
		function goodcom_order_set($store_id,$order_id,$orderStatus,$orderDate,$orderTime,$orderReason)
		{
			$orders =  Order::where('order_number',$order_id)->get();
			if((empty($orders))||(count($orders)<1)){
				return 'err';
			}
			$order =$orders[0];
			$date =  $orderDate ;
			$His = $orderTime ;
			$d = substr($date, 0, 2);
			$m = substr($date, 2, 2);
			$Y = '20'.substr($date, 4, 2);
			$order_processsed = ''.$Y.'-'.$m.'-'.$d.' '.$His.'';

			if('rejected' == $orderStatus){
				$reject_reason =  str_replace('"','',$orderReason);
				$order->update([
					'order_status' => 'order_cancelled_by_seller',
					'cancelled_date' => $order_processsed,
					'cancelled_reason' => $reject_reason,
				]);

				$order_status=3;
				$ret = 'ok';
			}
			else if('accepted' == $orderStatus){
				$order_status=2;
				$accept_time = $orderReason ;
				
				$ret = 'ok';
				$old_accept_status=$order['order_status'];
				if($old_accept_status != 'order_placed'){
						$order_status=4;
						$ret = $this->GcApi_HttpC_Print('Before confirming the order, the order status has been changed to:'.displayOrderStatus($old_accept_status),1);
				}
				if('ok'==$ret){
				
					if($order['order_type']=='is_delivery'){
						$order->update([
							'order_status' => 'order_processing',
						]);
					}
					else{
						$order->update([
							'order_status' => 'order_processing',
						]);
					}
				}	
			}
			else if('completed' == $orderStatus){
			
				$order_status=5;
				$accept_time = $orderReason ;
				
				$ret = 'ok';
				$old_accept_status=$order['order_status'];
				if($old_accept_status != 'order_processing'){
					//if(($old_accept_status!=2)||($old_accept_status!=5)){
						$order_status=4;
						$ret = $this->GcApi_HttpC_Display('Before confirming the order, the order status has been changed to:'.displayOrderStatus($old_accept_status),1);
					//}
				}
				if('ok'==$ret){
					$new_status='order_ready_for_pickup';
					if($order['order_type']=='is_delivery'){
						$new_status='order_out_for_delivery';
					}
					
					$order->update([
						'order_status' => $new_status,
					]);
				}	
			}
			if('ok'==$ret){
				$this->sendPOSOrderNotification($order);
			}

			return $ret;
		
		}
		public function sendPOSOrderNotification($order)
		{	
			\Log::info(json_encode($order));
			$order->update([
				'order_status' => 'order_processing',
			]);
			$message = 'Your Order Status Updated. Current status is ' . displayOrderStatus($order->order_status);
			$recipients = $order->userable->phone;
			$smsService = new SmsService();
			$smsService->sendMessage($message, $recipients);
			$types = ['user', 'seller'];
			foreach ($types as $type) {
				switch ($type) {
					case "user":
						$user = User::find($order['userable_id']);
						\Notification::send($user, new POSOrderUpdateNotification($order));
						break;
					case "seller":
						$restaurant = Restaurant::find($order['restaurant_id']);
						$user = Seller::find($restaurant['seller_id']);
						\Notification::send($user, new POSOrderUpdateNotification($order));
						break;
					case "admin":
						$user = Admin::first();
						\Notification::send($user, new POSOrderUpdateNotification($order));
						break;
				}
	
			}
		}
		public function getParameter()
		{
		 	$Settings=GcPrintermanage::limit(1)->get();
            $Setting = [
                "username"=>config("gcprinter.username"),
                "password"=>config("gcprinter.password"),
                "UserAgent"=>config("gcprinter.agent"),
            ];
			if(count($Settings)>0){
				 $Setting=$Settings[0];
			}
			return $Setting;
		}
}
