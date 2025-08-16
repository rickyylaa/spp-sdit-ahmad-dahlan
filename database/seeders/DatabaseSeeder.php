<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            AdminSeeder::class,
            KepsekSeeder::class,
            OperatorSeeder::class,
            WaliSeeder::class,
            KelasSeeder::class,
            SiswaSeeder::class,
            SppSeeder::class,
            RekeningSeeder::class,
        ]);
    }
}
