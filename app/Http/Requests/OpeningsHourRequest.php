<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpeningsHourRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
                'admin_commission' => [
                    'required',
                    'digit:3',
                ],
            ];

        if($this->getMethod() == "POST")
        {
            $rules += [
                'restaurant_id' => [
                    'required',
                    'unique:openingshours,restaurant_id',
                ],
            ];
        }
        
        return $rules;
            //
        
    }
}
