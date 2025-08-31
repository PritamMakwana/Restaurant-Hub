<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResturantGiftCard extends Model
{
    use HasFactory;

    protected $guarded = [''];

    public static function checkGiftCardAvailableWithResturant($giftCardId, $resturantId):string
    {
        $isExist = self::where('gift_card_id', $giftCardId)->where('restaurant_id', $resturantId)->first();
        if($isExist) {
            return 'true';
        } else {
            return 'false';
        }
    }

    public function giftCard()
    {
        return $this->belongsTo(GiftCard::class);
    }
}
