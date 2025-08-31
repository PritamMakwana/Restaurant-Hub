<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RestaurantRepresentativesPayout extends Model
{
    protected $guarded = [];

    /**
     * Get the representative associated with the payout.
     */
    public function representative()
    {
        return $this->belongsTo(RestaurantRepresentative::class, 'restaurant_representatives_id');
    }
}
