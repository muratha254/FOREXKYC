<?php

use Illuminate\Database\Seeder;
use App\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create an admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@junctionforex.co.ke',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'phone' => '+254700000000',
            'status' => 'active',
            'role' => 'admin',
            'is_admin' => 1,
        ]);

        // Create a few test users manually
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'name' => 'Test User ' . $i,
                'email' => 'user' . $i . '@junctionforex.co.ke',
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => '+25470000000' . $i,
                'status' => 'active',
                'role' => 'user',
                'is_admin' => 0,
            ]);
        }
    }
}
