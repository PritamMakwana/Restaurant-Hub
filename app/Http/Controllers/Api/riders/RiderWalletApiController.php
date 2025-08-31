<?php

namespace App\Http\Controllers\Api\riders;

use App\Http\Controllers\Controller;
use App\Models\RiderWallet;
use App\Models\RiderWalletTransaction;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Mollie\Api\MollieApiClient;
use Mollie\Laravel\Facades\Mollie;

/*  
   This controller is responsible for dealing with wallet for riders.
  */

class RiderWalletApiController extends Controller
{

    protected $rider;
    private $username;
    private $password;

    /** Define constructor method to get rider from auth*/
    public function __construct()
    {
        $this->rider = Auth::guard('rider-api')->user();
        try {
            Mollie::api()->setApiKey(env('MOLLIE_API_KEY', 'live_TeHRhVRxrdww9FN3UJ4asEjKK38RBQ'));
            $this->username = env('MOLLIE_CLIENT_ID');
            $this->password = env('MOLLIE_CLIENT_SECRET');
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }


    /**
     * This method is used to get the wallet amount of a rider
     * @method GET api/rider/wallet
     * @return JsonResponse
     */
    public function getWalletAmount()
    {

        try {
            $riderWalletTransactions = RiderWalletTransaction::where('rider_id', $this->rider->id)->get();
         
            $balance = $this->rider->riderWallet->balance;
            $data = [
                'balance' => $balance,
                'transactions' => $riderWalletTransactions,
            ];

            $return = ['data' => $data, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This method is used to store the wallet amount of a rider
     * @method POST api/rider/wallet/add-amount-online/
     * @return JsonResponse
     */
    public function storeWalletAmountOnline(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric',
        ]);

        try {

            $this->rider->riderWallet->increment('balance', $request->amount);

            $updatedBalance = $this->rider->riderWallet->balance;

            $transactionId = bin2hex(random_bytes(10));

            $riderWalletTransaction = $this->rider->riderWallet->riderWalletTransactions()->create([
                'rider_id' => $this->rider->id,
                'transaction_id' => $transactionId,
                'amount' => $request->amount,
                'current_amount' => $updatedBalance,
                'type' => 'credit',
                'mode' => 'online',
                'status' => 'received'
            ]);


            $this->paymentProcess($riderWalletTransaction->amount, $transactionId);

            $balance = $this->rider->riderWallet->balance;

            $message = [
                'recharge' => number_format($riderWalletTransaction->amount, 2),
                'balance' =>  number_format($balance, 2),
                'message' => "Amount recharged successfully",
            ];
            $return = ['data' => $message, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }


    /**
     * This method is used to store the manually wallet amount of a rider
     * @method POST api/rider/wallet/add-amount-offline
     * @return JsonResponse
     */
    public function storeWalletAmountOffline(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric',
            'screenshot' => 'required|mimes:jpeg,jpg,png,gif'
        ]);

        try {
            $transactionId = bin2hex(random_bytes(10));
            $image = $request->file('screenshot');
            $fileName = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            public_path('upload/rider/wallet/' . $fileName);
            $image->move(public_path('upload/rider/wallet'), $fileName);
            $saveUrl = 'upload/rider/wallet/' . $fileName;
            $this->rider->riderWallet->riderWalletTransactions()->create([
                'rider_id' => $this->rider->id,
                'transaction_id' => $transactionId,
                'screenshot' => $saveUrl,
                'amount' => $request->amount,
                'type' => 'credit',
                'mode' => 'offline',
                'status' => 'pending',
            ]);

            $message = [
                'message' => "Amount recharge request sent"
            ];
            $return = ['data' => $message, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }



    /** connect with mollie
     */
    private function paymentProcess($amount, $transactionId)
    {   
        $mollie = new MollieApiClient();
        $mollie->setApiKey(env('MOLLIE_API_KEY', 'test_f8jrmG6eKvE4WnyPGcdgyTWvnV5zkf'));
        $payment = $mollie->payments->create([
            'amount' => [
                'currency' => 'EUR',
                'value' => sprintf('%0.2f', $amount),
            ],
            'description' => 'Payment Added by a rider',
            "redirectUrl" => route('confirm.rider.payment', $transactionId),
        ]);
        $payment = $mollie->payments->get($payment->id);
        return $payment;
    }
}
