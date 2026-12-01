<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@aquariumstore.lt'],
            [
                'name' => 'admin',
                'email_verified_at' => now(),
                'password' => Hash::make('Admin123!'),
            ]
        );

        $this->call(ProductSeeder::class);
    }
}
