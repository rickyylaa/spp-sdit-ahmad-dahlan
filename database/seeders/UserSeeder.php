<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        User::create([
            'username' => 'admin',
            'password' => Hash::make(1),
            'role' => 'admin'
        ]);

        User::create([
            'username' => 'kepsek',
            'password' => Hash::make(1),
            'role' => 'kepsek'
        ]);

        User::create([
            'username' => 'operator',
            'password' => Hash::make(1),
            'role' => 'operator'
        ]);

        User::create([
            'username' => 'wali',
            'password' => Hash::make(1),
            'role' => 'wali'
        ]);
    }
}
