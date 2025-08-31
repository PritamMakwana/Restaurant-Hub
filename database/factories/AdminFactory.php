<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => 'Tej Nepali',
            'email' => 'gsmtej@gmail.com',
            'phone' => '0487821455',
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'stauts' => '1',
            'remember_token' => 'XXXXXXXXXXXXXXXXXXXXXX',
            'current_team_id' => '1',
            'profile_photo_path' => 'XXXXXXXXXXX',
        ];
    }
}
