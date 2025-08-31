<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryChargeRestaurant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryChargeRestaurantDistance extends Model
{
    use HasFactory;
    protected $table = 'delivery_charges_restaurant_distance';
    protected $guarded = [];
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class,'delivery_charges_restaurant_id');
    }
    public function deliveryChargeRestaurant()
    {
        return $this->belongsTo(DeliveryChargeRestaurant::class, 'delivery_charges_restaurant_id');
    }
}
