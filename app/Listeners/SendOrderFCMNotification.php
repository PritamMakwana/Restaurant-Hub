<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Events\FCMNotificationEvents;
use Log;

class SendOrderFCMNotification
{

    public $user = null;
    public $userId = null;
    public $message = null;
    public $messageBody = null;
    public $data = [];
    public $logChannel;
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        $this->logChannel = Log::channel('fcmnotificationlogs');
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */

    public function handle(FCMNotificationEvents $event)
    {
        try {
            $this->user = $event->user;
            $this->userId = $event->user->id;
            $this->message = $event->message;
            $this->messageBody = $event->messageBody;
            $this->data = $event->data;

            if (empty($this->userId) || empty($this->message) || empty($this->messageBody) || empty($this->data)) {
                $this->logChannel->info('Please check required parameter which contains to send notification');
                return false;
            }

            $this->sendNotification();
        } catch (\Exception $e) {
            $this->logChannel->info('Failed to send notification Exception: ' . PHP_EOL . $e->getTraceAsString());
        }
    }

    /**
     * FCM push notification
     *
     * @return response()
     */
    private function sendNotification()
    {
        try {

            $customData = [];
            if (isset($this->data) && !empty($this->data)) {
                $customData['data'] = $this->data;
            }

            $message = array(
                "title" => $this->message,
                "body" => $this->messageBody
            );

            $server_api_key = !empty(env('SERVER_API_KEY_FCM')) ? env('SERVER_API_KEY_FCM') : null;

            $this->logChannel->info("picking the SERVER_API_KEY_FCM from server");


            if (is_null($server_api_key)) {
                $this->logChannel->info("Check for SERVER API KEY in .env");
                return false;
            }

            //TODO add conditional send mechanisms if drive or customer case
            $device_token = $this->user->device_token;

            if (empty($device_token)) {
                $this->logChannel->info("Given userId {$this->userId} does not has device_token.");
                return false;
            }
            // payload data, it will vary according to requirement
            $data = [
                "to" => $device_token, // for single device id
                "notification" => $message,
            ];

            //if custom data has value append it to payload
            if (isset($customData) && !empty($customData)) {
                $data = array_merge($data, $customData);
            }

            $dataString = json_encode($data);

            $headers = [
                'Authorization: key=' . $server_api_key,
                'Content-Type: application/json',
            ];

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://fcm.googleapis.com/fcm/send',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $dataString,
                CURLOPT_HTTPHEADER => $headers,
            ));

            $response = curl_exec($curl);

            curl_close($curl);

            $this->logChannel->info("notification successfully sent to user {$this->user->name} with userId {$this->userId} along with {$response}, these message data and message body is {$message} and custom data is {$dataString}");

            $result = false;
            if (isset($response) && !empty($response)) {
                $result = json_decode($response)->success;
            }
            return $result;
        } catch (\Exception $e) {
            $this->logChannel->critical('Failed to send notification Exception: ' . PHP_EOL . $e->getTraceAsString());
            return false;
        }
    }
}
