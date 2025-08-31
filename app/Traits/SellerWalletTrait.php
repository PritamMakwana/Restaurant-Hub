<?php

namespace App\Traits;

trait SellerWalletTrait
{

    /**
     * This function is used to create or update seller wallet
     * @param SellerID
     * @param Amount
     * @return void
     * */
    private function createOrUpdateWallet($seller, $order = null, $riderId = null)
    {
        $sellerWallet = $seller->sellerWallet;
        if (!$sellerWallet) {
            $walletNumber = mt_rand(1000000000, 9999999999);
            $sellerWallet = $seller->sellerWallet()->create([
                'wallet_number' => $walletNumber,
            ]);
        }

        $sellerWallet->increment('balance', $order->original_amount);

        $transactionId = bin2hex(random_bytes(10));
        $updatedBalance = $sellerWallet->balance;
        $sellerWallet->sellerWalletTransactions()->create([
            'order_id' => $order->id ?? null,
            'rider_id' => $riderId ?? null,
            'transaction_id' => $transactionId,
            'amount' => $order->original_amount,
            'current_amount' => $updatedBalance,
            'type' => 'credit',
            'mode' => 'Cash On Delivery',
        ]);
    }

     /**
     *  decrement balance from a seller's wallet and add transaction
     * @param PayOut $payout
     * @return void
     * */
    private function decrementSellerBalance($payout)
    {
        $sellerWallet = $payout->seller->sellerWallet;

        $sellerWallet->decrement('balance', $payout->amount);

        $transactionId = bin2hex(random_bytes(10));
        $updatedBalance = $sellerWallet->balance;

        $sellerWallet->sellerWalletTransactions()->create([
            'transaction_id' => $transactionId,
            'amount' => $payout->amount,
            'current_amount' => $updatedBalance,
            'type' => 'debit',
            'mode' => 'Payout',
        ]);

     
    }

    
}
