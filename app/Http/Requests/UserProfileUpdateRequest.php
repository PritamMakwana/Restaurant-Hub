<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class UserProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'profile_photo_path' => 'nullable|image|max:2048',
            'name' => 'required',
            'phone' => 'required|digits:10',
            'old_password' => 'nullable',
            'password' => 'nullable|min:8|confirmed',
            'new_email' => 'nullable|email|confirmed'
        ];
    }

    public function withValidator($validator)
    {
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator->errors());
        }
    }

    protected function prepareForValidation()
    {
        $user = auth()->guard('web')->user();
        if ($this->filled('old_password')) {
            if (Hash::make($this->old_password) != $user['password']) {
                return redirect()->back()->with('old_password_mismatch', 'Old Password Does Not Match');
            }
        }
    }
}
