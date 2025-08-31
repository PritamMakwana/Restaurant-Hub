<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seller;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
    //    \App\Models\Seller::Factory(1)->create();
    //    \App\Models\Admin::Factory(1)->create();
       $this->call([
        RolesSeeder::class,
    ]);
    }
}
