<?php

namespace App\Traits;

use App\Models\CustomerAddress;
use App\Models\DeliveryPostcode;
use App\Models\Product;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Openingshour;
use App\Facades\Cart;

trait ComissionTrait
{
    /**
     * This function is used to get Total Admin Comission
     * @return Integer
     */

    public function getTotalAdminComission()
    {
        $orders = Order::select('restaurant_id', 'original_amount', 'order_type')->get();
        return $this->calculateComission($orders);
    }


    /**
     * This function is used to calculate the Comission
     * @param Orders
     * @return Float
     */

    public function calculateComission($orders)
    {
        $comission = 0;
        foreach($orders as $order){
            $comissionRates = Openingshour::select('admin_commission', 'delivery_commission')
            ->where('restaurant_id', $order['restaurant_id'])->first();
            $restaurant = Restaurant::select('deliverby')->where('id', $order['restaurant_id'])->first();
            if($restaurant['deliverby'] == 'Merchant'){
                $totalComissionPercent = str_replace('%', '', $comissionRates['admin_commission']);
            }elseif($restaurant['deliverby'] == 'Admin' && ($order['order_type'] == 'is_delivery')){
                $totalComissionPercent = str_replace('%', '', $comissionRates['admin_commission']) + str_replace('%', '', $comissionRates['delivery_commission']);
            }elseif($restaurant['deliverby'] == 'Admin' && ($order['order_type'] == 'is_takeaway')){
                $totalComissionPercent = str_replace('%', '', $comissionRates['admin_commission']);
            }





            $comission += $order['original_amount'] * ($totalComissionPercent/100);
        }
        return round($comission, 2);
    }
}
