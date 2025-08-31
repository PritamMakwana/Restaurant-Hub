<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserGiftCard extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function giftCard()
    {
        return $this->belongsTo(GiftCard::class);
    }
}
