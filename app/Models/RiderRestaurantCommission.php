<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderRestaurantCommission extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * these function is useful to calculate the commision baseed
     * on the distance
     * 
     * @param int $distance
     */
    public static function calculateDistanceBasisCommission($distance)
    {
        $commission = Self::where('from', '<=', $distance)->where('to', '>=', $distance)->first();
        $amount = 0;
        if ($commission) {
            $amount = $commission->amount;
        } 
        return $amount;
    }
}
