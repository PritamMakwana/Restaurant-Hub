<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\CartItem;

class Carts extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $fillable = ['items_count', 'gift_card_id', 'items_quantity', 'coupon_code', 'cart_tax', 'sub_total', 'grand_total', 'discount_amount', 'cart_token', 'userable_type', 'userable_id'];

    /**
     * This function is used to get the User
     */

    public function userable()
    {
        return $this->morphTo();
    }

    //  this function is used to build relationship with cartItems model     
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }
}
