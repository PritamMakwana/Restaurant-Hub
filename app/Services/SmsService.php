<?php
namespace App\Services;

use Twilio\Rest\Client;
use Illuminate\Support\Facades\Log;

class SmsService
{
    protected $client;
    protected $twilioNumber;

    public function __construct()
    {
        $this->client = new Client(getenv("TWILIO_SID"), getenv("TWILIO_AUTH_TOKEN"));
        $this->twilioNumber = getenv("TWILIO_NUMBER");
    }


    /**
     * Sends sms to user using Twilio's programmable sms client
     */
    public function sendMessage($message, $recipients)
    {
        try {

            $this->client->messages->create(
                $recipients,
                ['from' => $this->twilioNumber, 'body' => $message]
            );

            Log::info($message . ' 🥰 Recipient is ' . $recipients);
            return true;
        } catch (\Exception $e) {
            Log::error("Twilio API Exception: " . $e->getMessage());
        }
    }

}