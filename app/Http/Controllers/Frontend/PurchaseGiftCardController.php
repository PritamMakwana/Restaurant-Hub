<?php

namespace App\Http\Controllers\Frontend;

use Exception;
use App\Models\GiftCard;
use Illuminate\Http\Request;
use Mollie\Laravel\Facades\Mollie;
use App\Http\Controllers\Controller;
use App\Models\UserGiftCard;
use Illuminate\Support\Facades\Auth;
use Mollie\Api\MollieApiClient;

class PurchaseGiftCardController extends Controller
{

    private $username;
    private $password;
    /**
     * Set the Mollie API Key
     */
    public function __construct()
    {
        try {
            $this->username = env('MOLLIE_CLIENT_ID');
            $this->password = env('MOLLIE_CLIENT_SECRET');
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /** Prepare for mollie payment for purchase gift card
     */
    public function preparePayment(Request $request)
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
            $payment = $this->paymentProcess($amount, $giftCardNumber);
            return redirect($payment->getCheckoutUrl(), 303);
        } catch (Exception $e) {
            echo ($e->getMessage());
        }
    }

    /** connect with mollie
     */
    private function paymentProcess($amount, $giftCardNumber)
    {   
        $mollie = new MollieApiClient();
        $mollie->setApiKey(env('MOLLIE_API_KEY', 'test_f8jrmG6eKvE4WnyPGcdgyTWvnV5zkf'));
        $payment = $mollie->payments->create([
            'amount' => [
                'currency' => 'EUR',
                'value' => sprintf('%0.2f', $amount),
            ],
            'description' => 'Purchase of GIFT CARD By RestaurantHub',
            "redirectUrl" => route('giftcard.purchase.confirmation', $giftCardNumber),
        ]);
        $payment = $mollie->payments->get($payment->id);
        return $payment;
    }

    public function giftCardPurchaseConfirmation($giftCardNumber)
    {

        $giftCard = GiftCard::where('gift_card_number', $giftCardNumber)->first();
        $userId = Auth::user()->id;
        if ($giftCard) {
            $userGiftCard = UserGiftCard::where('gift_card_id', $giftCard->id)->where('user_id', $userId)->first();
            $userGiftCard->update(['is_payment_received' => '1', 'amount' => $giftCard->amount]);

            session()->flash('gift-card-success', 'You can check your gift amount in the profile page');
        } else {
            session()->flash('gift-card-success', 'something went wrong!');
        }

        return redirect()->route('homepage');
    }

    public function viewGift()
    {
        return view('frontend.giftcard.buy_giftcard');
    }
}
