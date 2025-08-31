<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GiftCard;
use App\Models\ResturantGiftCard;
use App\Models\User;
use App\Models\UserGiftCard;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;

class GiftCardController extends Controller
{

    /**
     * Get the gift card as per the resturant id
     * @method GET api/resturant-gift-card/get
     * @param Request $request
     * @return JSON
     */

    public function resturantGiftCard($resturantId)
    {
        try {
            $resturantGiftCard = ResturantGiftCard::where('restaurant_id', $resturantId)->with('giftCard')->get();
            $return = ['data' => $resturantGiftCard, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * Get the gift card as per the user
     * @method GET api/user-gift-card/get
     * @return JSON
     */

    public function userGiftCard()
    {
        try {
            $giftCards =  UserGiftCard::where('user_id', Auth::user()->id)->with('giftCard')->get();
            $sharedGiftCards = UserGiftCard::where('shared_user_id', Auth::user()->id)->with('giftCard')->get();
            $data = [
                'user_gift_card' => $giftCards,
                'shared_gift_card' => $sharedGiftCards,
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * Get the gift card as per the user
     * @method POST api/user-transfer-gift-card/
     * @return JSON
     */
    public function transferGiftCard(Request $request)
    {
        try {
            $user = User::where('email', $request->email)->first();
            if ($user) {
                UserGiftCard::where('user_id', Auth::user()->id)->where('gift_card_id', $request->gift_card_id)->update(['shared_user_id'=> $user->id]);
                $data = [
                    'message' => 'Gift Card Successfully Transfered',
                    'status' => 'success'
                ];
                $return = ['data' => $data, 'type' => 'success'];
                return responseMessage($return);
            } else {
                $data = [
                    'message' => 'Customer Not Found',
                    'status' => 'error'
                ];
                $return = ['data' => [], 'type' => 'success'];
                return responseMessage($return);
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }

    /**
     * Gift card purchase by the user
     * @method POST api/purchase-gift-card/
     * @return JSON
     */
    public function purchaseGiftCard(Request $request)
    {
        try {
            $giftCardNumber = bin2hex(random_bytes(10));
            $amount = $request->amount;
            $userId = Auth::user()->id;
            if ($request->gift_card_id) {
                UserGiftCard::where('gift_card_id', $request->gift_card_id)->where('user_id', $userId)->where('is_payment_received', '0')->delete();
                UserGiftCard::create([
                    'user_id' => $userId,
                    'gift_card_id' => $request->gift_card_id
                ]);
                $giftCardNumber =  GiftCard::where('id', $request->gift_card_id)->first()->gift_card_number;
            } else {
                $giftCard = GiftCard::create([
                    'gift_card_number' => $giftCardNumber,
                    'amount' => $amount,
                    'user_id' => Auth::user()->id
                ]);
                UserGiftCard::create([
                    'user_id' => $userId,
                    'gift_card_id' => $giftCard->id
                ]);
            }
            $data = [
                'gift_card_number' => $giftCardNumber,
            ];
            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
