<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * Get the value
     */

    public static function getValue($key)
    {
        return Self::where('key', $key)->pluck('value')->first();
    }
}
