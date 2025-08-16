<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        // $faker = Faker::create('id_ID');

        // for ($tingkat = 1; $tingkat <= 6; $tingkat++) {
        //     foreach (['A', 'B', 'C', 'D'] as $huruf) {
        //         Kelas::create([
        //             'nama_kelas' => "Kelas {$tingkat}{$huruf}",
        //             'tingkat' => $tingkat,
        //             'wali_kelas' => $faker->name(),
        //             'isi_kelas' => 0
        //         ]);
        //     }
        // }

        $faker = Faker::create('id_ID');

        $data = [
            ['nama_kelas' => 'Kelas 1A', 'tingkat' => 1],
            ['nama_kelas' => 'Kelas 2B', 'tingkat' => 2],
        ];

        foreach ($data as $kelas) {
            Kelas::create([
                'nama_kelas' => $kelas['nama_kelas'],
                'tingkat' => $kelas['tingkat'],
                'wali_kelas' => $faker->name(),
                'isi_kelas' => 0
            ]);
        }
    }
}
