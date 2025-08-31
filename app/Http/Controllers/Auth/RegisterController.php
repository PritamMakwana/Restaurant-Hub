<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Exception;
use App\Models\Referrals;
use App\Models\UserReferral;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'min:5', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'password_confirmation' => ['required', 'same:password'],
            'phone' => ['required'],
            'address_register' => ['required', 'min:5'],
            'postcode_register' => ['required'],
            'city_register' => ['required'],
            'device_token' => [],
            'referral_code' => 'nullable',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        try {
            $referral = Referrals::first();

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'phone' => $data['phone'],
                'device_token' => $data['device_token'],
                'referral_code' => $referral->referral_code_prefix . rand(111111, 999999),
            ]);

            $address =  $data['address_register'] . ', ' .
                $data['city_register'] . ', ' .
                $data['postcode_register'];
            list($latitude, $longitude) = getLatLong($address);

            $user->customerAddresses()->create([
                'name' => $data['name'],
                'phone_number' => $data['phone'],
                'address_register' => $data['address_register'],
                'city_register' => $data['city_register'],
                'postcode_register' => $data['postcode_register'],
                'is_default' => '1',
                'lat' => $latitude,
                'long' => $longitude,
            ]);


            if (!empty($data['referral_code'])) {
                $userReferralCode = User::where('referral_code', $data['referral_code'])->first();
                if ($userReferralCode) {
                    UserReferral::create([
                        'referred_by' => $userReferralCode->id ?? '',
                        'user_id' => $user->id ?? '',
                    ]);
                }
            }

            return $user;
            // return $data;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to register the user
     * @method POST /api/register
     * @param Request
     * @return JSON
     */

    public function apiRegister(Request $request)
    {
        try {
            $validator = $this->validator($request->all());
            if ($validator->fails()) {
                $return = ['data' => $request->all(), 'type' => 'error', 'validationMessage' => $validator->errors()];
                return responseMessage($return);
            }

            $user = $this->create($validator->validated());
            if ($user) {
                $userData = [
                    'success' => true,
                    'message' => 'User Registered Successfully',
                    'user' => $user
                ];
                $return = ['data' => $userData, 'type' => 'success'];
                return responseMessage($return);
            }
        } catch (Exception $e) {
            $return = ['data' => [], 'type' => 'error', 'errorMessage' => errorMessageDetail($e)];
            return responseMessage($return);
        }
    }
}
