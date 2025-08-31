<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class formBasic extends Model
{
    use HasFactory;
    protected $fillable = [
        'restaurant_id',
        'restaurant_name',
        'postcode',
        'city',
        'min_order',
    ];
}

