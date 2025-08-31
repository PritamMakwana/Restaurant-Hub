<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Order;

class Guest extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $guard = 'guest';

    protected $guarded = [];

    /**
     * This function is used to get all the user orders
     */

    public function orders()
    {
        return $this->morphOne(Order::class, 'userable');
    }

    public function customerAddresses()
    {
        return $this->morphMany(CustomerAddress::class, 'userable');
    }
    public function customerOrders()
    {
        return $this->morphMany(Order::class, 'userable');
    }

    public function carts()
    {
        return $this->morphOne(Carts::class, 'userable');
    }
}
