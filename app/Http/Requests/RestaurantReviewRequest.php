<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RestaurantReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'restaurant_id' => 'required|exists:restaurants,id',
            'food_rating' => 'required|min:1|max:5',
            'location_rating' => 'required|min:1|max:5',
            'service_rating' => 'required|min:1|max:5',
            'price_rating' => 'required|min:1|max:5',
            'title' => 'required|min:3',
            'review' => 'required|min:3',
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->guard('web')->check();
    }
}
