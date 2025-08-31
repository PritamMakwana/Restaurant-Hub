<?php

namespace App\Http\Controllers\Api\riders;

use App\Http\Controllers\Controller;
use App\Models\Rider;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;

/*
      This controller is responsible for rider authentication
  */


class RiderAuthController extends Controller
{

  /**
   * This method is used to login a rider
   * @method POST api/rider/login
   * @param Request $request
   * @return JsonResponse
   */
  public function login(Request $request)
  {
    try {
      $validator = Validator::make($request->all(), [

        'email' => 'required|email',
        'password' => 'required|min:8',
      ]);

      $data = $request->all();

      if ($validator->fails()) {
        $return = ['data' => $data, 'type' => 'error', 'validationMessage' => $validator->errors()];
        return responseMessage($return);
      }

      if (Auth::guard('rider')->attempt(['email' => $request->email, 'password' => $request->password])) {
        $rider = Rider::where('email', $request->email)->firstOrFail();
        $token = $rider->createToken('riderToken')->accessToken;


        if (isset($request->device_token)) {
          $rider->device_token = $request->device_token;
          $rider->save();
        }

        $credentialSuccess = [
          'success' => true,
          'message' => 'Login Successful',
          'token' => $token,
          'rider' => $rider,
        ];

        $return = ['data' => $credentialSuccess, 'type' => 'success'];
        return responseMessage($return);
      }

      $return = ['data' => [], 'type' => 'error', 'othersError' => 'Credentials are wrong'];
      return responseMessage($return);
    } catch (Exception $e) {
      $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
      return responseMessage($return);
    }
  }


  /**
   * This method is used to logout a rider
   * @method POST api/rider/logout
   * @return JsonResponse
   */
  public function logout()
  {
    try {
      $accessToken = auth('rider-api')->user()->token();

      $accessToken->revoke();

      $logoutSuccess = [
        'success' => true,
        'message' => 'Logout Successful',
      ];
      $return = ['data' => $logoutSuccess, 'type' => 'success'];
      return responseMessage($return);
    } catch (Exception $e) {
      $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
      return responseMessage($return);
    }
  }
}
