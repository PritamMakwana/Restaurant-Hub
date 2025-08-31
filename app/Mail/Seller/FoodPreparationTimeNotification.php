<?php

namespace App\Mail\Seller;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;


class FoodPreparationTimeNotification extends Mailable
{
    use Queueable, SerializesModels;

   
    public $order;
    public $deliveryTime;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Order $order, $deliveryTime)
    {
        $this->order = $order;
        $this->deliveryTime = $deliveryTime;
    }


    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.seller.order_notification')
            ->subject('Send Food Preparation Time Notification')
            ->with([
                'orderNumber' => $this->order->order_number,
                'deliveryTime' => $this->deliveryTime,
                'customerName' => $this->order->customerAddress->name,
                'restaurantName' => $this->order->restaurant->restaurantname,
                'restaurantPhone' => $this->order->restaurant->phone,
            ]);
    }
}
