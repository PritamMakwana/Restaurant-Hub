<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiftCard extends Model
{
    use HasFactory;
    protected $fillable = ['name','user_id','shared_user_id','gift_card_number','amount','status','is_admin'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userGiftCard()
    {
        return $this->hasOne(UserGiftCard::class);
    }
}

