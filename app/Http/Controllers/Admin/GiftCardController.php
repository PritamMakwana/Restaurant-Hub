<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use App\Models\GiftCard;
use App\Models\Restaurant;
use App\Models\ResturantGiftCard;
use Exception;
use Illuminate\Support\Facades\DB;

class GiftCardController extends Controller
{
    /**
     * This function is create a gift card
     * 
     */
    public function giftCardView()
    {
        $giftCards = GiftCard::orderBy('id', 'DESC')->where('is_admin','1')->get();
        $restaurants = Restaurant::orderBy('restaurantname', 'ASC')->get();

        return view('backend.giftcard.view_gift_card', compact('giftCards', 'restaurants'));
    }

    public function giftCardStore(Request $request)
    {
        try {
            DB::beginTransaction();
            $data = $request->all();
            $giftCardNumber = bin2hex(random_bytes(10));

            $data['is_admin'] = '1';
            $data['gift_card_number'] = $giftCardNumber;

            $giftCard = GiftCard::create($data);

            foreach ($data['restaurant_id'] as $resturnatid) {
                $restaurantGiftCardData = [
                    'restaurant_id' => $resturnatid,
                    'gift_card_id' => $giftCard->id,
                ];
                ResturantGiftCard::create($restaurantGiftCardData);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Gift Card Created Successfully');
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
        }
    }

    public function giftCardEdit($id)
    {
        $giftCard = GiftCard::where('id', $id)->first();
        $restaurants = Restaurant::orderBy('restaurantname', 'ASC')->get();
        $giftCards = GiftCard::orderBy('id', 'DESC')->where('is_admin','1')->get();
        $resturantGiftCards = ResturantGiftCard::where('gift_card_id', $id)->get();


        return view('backend.giftcard.edit_gift_card', compact('giftCards', 'giftCard', 'restaurants', 'resturantGiftCards'));
    }

    public function giftCardUpdate(Request $request, $id)
    {
        try {
            DB::beginTransaction();
            $data = $request->except('_token');

            $data['is_admin'] = '1';
            $resturantIds = $data['restaurant_id'];
            unset($data['restaurant_id']);

            GiftCard::where('id', $id)->update($data);
            ResturantGiftCard::where('gift_card_id', $id)->delete();

            foreach ($resturantIds as $resturnatid) {
                $restaurantGiftCardData = [
                    'restaurant_id' => $resturnatid,
                    'gift_card_id' => $id,
                ];
                ResturantGiftCard::create($restaurantGiftCardData);
            }

            DB::commit();

            return redirect()->back()->with('success', 'Gift Card Udpated Successfully');
        } catch (Exception $e) {
            DB::rollBack();
        }
    }

    public function giftCardDelete($id)
    {
        try {
            GiftCard::where('id', $id)->delete();
            return redirect()->back()->with('success', 'Gift Card Deleted Successfully');
        } catch (Exception $e) {
            DB::rollBack();
        }
    }
}
