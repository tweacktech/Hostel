<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Hostel;
use App\Models\Floor;
use App\Models\Room;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Create admin user
        User::create([
            'first_name' => 'Admin',
            'surname' => 'User',
            'email' => 'admin@plasu.edu.ng',
            'phone' => '08000000000',
            'next_of_kin_phone' => '08000000001',
            'next_of_kin_name' => 'Admin Next of Kin',
            'address' => 'Admin Address',
            'state_of_origin' => 'Anambra',
            'reg_no' => 'ADMIN001',
            'department' => 'Administration',
            'campus' => 'ifite',
            'gender' => 'male',
            'passport' => 'admin.jpg',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        // Create sample hostels
        $maleHostel = Hostel::create([
            'name' => 'Male Hostel A',
            'address' => 'Block A, plasu Campus',
            'type' => true, // Male
        ]);

        $femaleHostel = Hostel::create([
            'name' => 'Female Hostel B',
            'address' => 'Block B, plasu Campus',
            'type' => false, // Female
        ]);

        // Create floors for male hostel
        for ($i = 1; $i <= 3; $i++) {
            $floor = Floor::create([
                'hostel_id' => $maleHostel->id,
                'num' => $i,
            ]);

            // Create rooms for each floor
            for ($j = 1; $j <= 10; $j++) {
                Room::create([
                    'floor_id' => $floor->id,
                    'num' => $j,
                    'price' => rand(8000, 15000),
                    'room_type' => $j <= 5 ? 'room' : 'chalet',
                    'location' => $j <= 5 ? 'inner' : 'outer',
                    'gender' => 'male',
                    'is_available' => rand(0, 1),
                ]);
            }
        }

        // Create floors for female hostel
        for ($i = 1; $i <= 3; $i++) {
            $floor = Floor::create([
                'hostel_id' => $femaleHostel->id,
                'num' => $i,
            ]);

            // Create rooms for each floor
            for ($j = 1; $j <= 10; $j++) {
                Room::create([
                    'floor_id' => $floor->id,
                    'num' => $j,
                    'price' => rand(8000, 15000),
                    'room_type' => $j <= 5 ? 'room' : 'chalet',
                    'location' => $j <= 5 ? 'inner' : 'outer',
                    'gender' => 'female',
                    'is_available' => rand(0, 1),
                ]);
            }
        }

        // Create sample students
        $departments = ['Computer Science', 'Engineering', 'Medicine', 'Law', 'Business'];
        $states = ['Anambra', 'Lagos', 'Rivers', 'Kano', 'Kaduna'];

        for ($i = 1; $i <= 20; $i++) {
            $gender = $i % 2 == 0 ? 'male' : 'female';
            User::create([
                'first_name' => 'Student' . $i,
                'surname' => 'Surname' . $i,
                'email' => 'student' . $i . '@plasu.edu.ng',
                'phone' => '080' . rand(10000000, 99999999),
                'next_of_kin_phone' => '080' . rand(10000000, 99999999),
                'next_of_kin_name' => 'Next of Kin ' . $i,
                'address' => 'Address ' . $i,
                'state_of_origin' => $states[array_rand($states)],
                'reg_no' => 'STU' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'department' => $departments[array_rand($departments)],
                'campus' => 'ifite',
                'gender' => $gender,
                'passport' => 'student' . $i . '.jpg',
                'role' => 'student',
                'password' => Hash::make('password'),
            ]);
        }
    }
}
