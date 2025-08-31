<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * This function is used to get the Customer Delivery Address
     */

    public function customerAddress()
    {
        return $this->belongsTo('App\Models\CustomerAddress');
    }

    /**
     * This function is used to get the OrderItems
     */

    public function orderItems()
    {
        return $this->hasMany('App\Models\OrderItem');
    }

    /**
     * This function is used to get the Order Restaurant Information
     */

    public function restaurant()
    {
        return $this->belongsTo('App\Models\Restaurant');
    }

    /**
     * This function is used to get the User
     */

    public function userable()
    {
        return $this->morphTo();
    }

    /**
     * Check If Order Belongs To Current User/Guest
     */

    public function orderBelongsToUser()
    {
        if (auth()->guard('web')->check()) {
            if (auth()->guard('web')->user()->id != $this->userable->id) {
                return false;
            }
            return true;
        }
        if (auth()->guard('guest')->check()) {
            if (auth()->guard('guest')->user()->id != $this->userable->id) {
                return false;
            }
            return true;
        }
        return false;
    }

    public function giftCard()
    {
        return $this->belongsTo(GiftCard::class);
    }

    /** Get rider order */
    public function riderOrders()
    {
        return $this->hasMany(RiderOrder::class);
    }
}
