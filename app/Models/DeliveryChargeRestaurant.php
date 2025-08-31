<?php

namespace App\Models;

use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Model;
use App\Models\DeliveryChargeRestaurantDistance;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeliveryChargeRestaurant extends Model
{
    use HasFactory;
    protected $table = 'delivery_charges_restaurant';
    protected $guarded = [];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function deliveryCharges()
    {
        return $this->hasMany(DeliveryChargeRestaurantDistance::class, 'delivery_charges_restaurant_id');
    }
}
