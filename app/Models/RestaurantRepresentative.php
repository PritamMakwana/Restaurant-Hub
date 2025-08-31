<?php

namespace App\Models;

use App\Models\RestaurantRepresentativesCommission;
use App\Models\RestaurantRepresentativesPayout;
use Illuminate\Foundation\Auth\User as Authenticatable;

class RestaurantRepresentative extends Authenticatable
{

    protected $guard = 'restaurant-representatives';

    protected $guarded = [];

    /**
     * Get the commissions for the representative.
     */
    public function commissions()
    {
        return $this->hasMany(RestaurantRepresentativesCommission::class, 'restaurant_representatives_id');
    }
    public function payouts()
    {
        return $this->hasMany(RestaurantRepresentativesPayout::class, 'restaurant_representatives_id');
    }
}
