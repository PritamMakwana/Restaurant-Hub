<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Seller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Exception;


class SellerForgotPasswordController extends Controller
{


    /**
     * Write code on Method
     *
     * @return response()
     */
    public function showForgetPasswordForm()
    {
        return view('seller.sellerforgot-password');
    }

    /**
     * Write code on Method
     *
     * @return response()
     */


    public function submitForgetPasswordForm(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users',
        ]);

        $seller = Seller::where('email', $request->email)->firstOrFail();
        $token = Str::random(64);

        $seller->update([
            'token' => $token,
        ]);

        Mail::send('emails.forgetPassword', ['token' => $token, 'email' => $request->email], function ($message) use ($request) {
            $message->to($request->email);
            $message->subject('Reset Password');
        });

        return redirect()->back()->with('success', 'Password Reset Link Sent!');
    }

    /**
     * This function is used to show the Password Reset Form
     * @method GET /seller/reset-password/{token}
     * @return Renderable
     */

    public function showResetPasswordForm($token, $email)
    {
        try {
            $seller = Seller::where([
                'email' => $email,
                'token' => $token
            ])->firstOrFail();
            return view('seller.sellerForgetPasswordForm', compact('seller'));
        } catch (Exception $e) {
            return redirect()->route('homepage')->with('error', $e->getMessage());
        }
    }

    /**
     * This function is used to reset password
     * @method POST /seller/reset-password
     * @param Request
     * @return Renderable
     */

    public function submitResetPasswordForm(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|confirmed',
            ]);
            $seller = Seller::where([
                'email' => $request->email,
                'token' => $request->token
            ])->firstOrFail();
            $seller->update([
                'password' => Hash::make($request->password),
            ]);
            return redirect()->route('seller_login_from');
        } catch (Exception $e) {
            return redirect()->back()->withErrors($e->validator);
        }
    }
}
