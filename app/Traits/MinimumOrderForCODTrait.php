<?php

namespace App\Traits;

use App\Models\Seller;
use App\Models\Order;

use Exception;

trait MinimumOrderForCODTrait
{
    /**
     * This function is used to validate if user have minimum order to place COD
     * from a particular restaurant or not
     * @param CustomerID
     * @param RestaurantID
     * @return Boolean
     */

    public function checkIfUserCanPlaceCOD($restaurantId, $sellerId)
    {
        try {
            // if (!auth()->guard('web')->check()) {
            //     return false;
            // }
            $orderCount = Order::where([
                'restaurant_id' => $restaurantId,
                'userable_id' => auth()->user()->id,
                'userable_type' => 'App\Models\User'
            ])->count();
            $sellerCodEnabled = $this->checkIfSellerCodEnabled($sellerId);
            if (!$sellerCodEnabled) {
                return false;
            }
            $sellerMinOrderCount = $this->getSellerMinimumCountForCOD($sellerId);
            if ($orderCount >= $sellerMinOrderCount) {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function returns minimum count to accept the COD Orders
     */

    function getSellerMinimumCountForCOD($sellerId)
    {
        try {
            $count = Seller::select('minimum_orders_for_cod')->where('id', $sellerId)->first();
            if ($count) {
                return (int) $count['minimum_orders_for_cod'];
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * Check if seller COD is enabled in settings
     */

    public function checkIfSellerCodEnabled($sellerId)
    {
        try {
            $count = Seller::where('id', $sellerId)->first();
            if ($count['cod_enabled'] == '1') {
                return true;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
