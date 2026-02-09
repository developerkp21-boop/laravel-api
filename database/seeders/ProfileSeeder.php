<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::updateOrCreate(
            ['user_id' => 1],
            [
                'profile_image' => 'profiles/user1.jpg',
                'gender' => 'male',
                'phone' => '9876543210',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'address' => 'Connaught Place, New Delhi',
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => 2],
            [
                'profile_image' => 'profiles/user2.jpg',
                'gender' => 'female',
                'phone' => '9123456780',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'address' => 'Bandra West, Mumbai',
            ]
        );
    }
}
