<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderOrder extends Model
{
    use HasFactory;
    protected $guarded = [];


    /** Returns an order */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }


    /** Returns a rider */
    public function rider() {
        return $this->belongsTo(Rider::class);
    }
}
