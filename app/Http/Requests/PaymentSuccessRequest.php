<?php

namespace App\Http\Requests;

use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class PaymentSuccessRequest extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'o' => 'required|exists:orders,order_number',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        try {
            if (!Auth::guard('web')->check() && !Auth::guard('guest')->check()) {
                return false;
            }
            return true;
        } catch (Exception $e) {
            return false;
        }
    }
}