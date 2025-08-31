<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * this function is used to register customer
     * 
     * @method POST /api/restaurant/customer/register
     * @param \Illuminate\Http\Request $request
     * @return response
     */
    public function register(Request $request)
    {
        try {
            $data = $request->all();
            $request->validate([
                'name' => 'required',
                'email' => 'email|required',
                'phone' => 'required',
                'address_register' => 'required',
                'postcode_register' => 'required',
                'city_register' => 'required',
                'password' => 'required',
            ]);
            $userArray = [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ];
            $user = User::create($userArray);
            $return = ['data' =>  $user, 'type' => 'success'];
            return responseMessage($return);
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
