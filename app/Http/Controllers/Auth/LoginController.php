<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Exception;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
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
        $this->middleware('guest')->except('logout');
    }

    /**
     * This function is used to authenticate the user via Passport
     * @param Request
     * @method POST /api/login
     */

    public function apiLogin(Request $request)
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

            if ($this->attemptLogin($request)) {
                $user = User::where('email', $request->email)->firstOrFail();
                $token = $user->createToken('adminToken')->accessToken;


                if (isset($request->device_token)) {
                    $user->device_token = $request->device_token;
                    $user->save();
                }

                $credentialSuccess = [
                    'success' => true,
                    'message' => 'Login Successful',
                    'token' => $token,
                    'mollie_key' => env('MOLLIE_API_KEY'),
                    'stripe_publishable_api_key' => env('STRIPE_PUBLISHABLE_API_KEY'),
                    'stripe_secret_api_key' => env('STRIPE_SECRET_API_KEY'),
                    'user' => $user,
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
     * This function is used for Google Login
     * @method GET google-login
     */

    public function googleLogin()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * This function is used to hangle the Google Login Callbacl
     * @method GET /google-login-callback
     * @return Rednerable
     */

    public function googleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $userExists = $this->checkIfGoogleUserExists($googleUser);
            if ($userExists) {
                Auth::login($userExists);
                return redirect()->route('dashboard');
            }
            $newUser = $this->createNewUser($googleUser);
            Auth::login($newUser);
            if (auth()->user()->customerAddresses()->count() === 0) {
                return redirect()->route('user.addresses.manage');
            }
            return redirect()->route('dashboard');
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    /**
     * Checks if Google user Already Exists or Not
     */

    public function checkIfGoogleUserExists($googleUser)
    {
        try {
            $user = User::where([
                'email' => $googleUser->email,
                'google_user_id' => $googleUser->id
            ])->first();
            if ($user) {
                return $user;
            }
            return false;
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    /**
     * This function is used to create a new user
     */

    public function createNewUser($googleUser)
    {
        try {
            return User::create([
                'name' => $googleUser->name,
                'phone' => '0000000000',
                'email' => $googleUser->email,
                'google_user_id' => $googleUser->id,
                'password' => Hash::make(bin2hex(random_bytes(7))),
            ]);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
