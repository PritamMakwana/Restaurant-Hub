<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $roles =
            [
                [
                    'name' => 'SuperAdmin',
                    'slug' => 'super-admin',
                ],
                [
                    'name' => 'Admin',
                    'slug' => 'admin',
                ],
                [
                    'name' => 'Sales',
                    'slug' => 'sales',
                ],
            ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
