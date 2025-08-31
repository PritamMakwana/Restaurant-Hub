<?php

namespace App\Models;

use App\Models\RestaurantRepresentative;
use App\Models\Seller;
use Illuminate\Database\Eloquent\Model;

class RestaurantRepresentativesCommission extends Model
{

    protected $guarded = [];

    /**
     * Get the representative associated with the commission.
     */
    public function representative()
    {
        return $this->belongsTo(RestaurantRepresentative::class, 'restaurant_representatives_id');
    }

    /**
     * Get the seller associated with the commission.
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
