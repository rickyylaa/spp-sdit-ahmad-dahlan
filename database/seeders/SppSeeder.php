<?php

namespace Database\Seeders;

use App\Models\Spp;
use App\Models\Kelas;
use App\Models\Siswa;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SppSeeder extends Seeder
{
    public function run()
    {
        // $faker = Faker::create('id_ID');

        // $angkatanMin = Siswa::min('angkatan');
        // $angkatanMax = Siswa::max('angkatan');

        // if (!$angkatanMin || !$angkatanMax) {
        //     $angkatanMin = 2020;
        //     $angkatanMax = 2024;
        // }

        // $baseNominal = 400000;
        // $naikPerTahun = 50000;

        // for ($angkatan = $angkatanMin; $angkatan <= $angkatanMax; $angkatan++) {
        //     $angkatan = (string) $angkatan;
        //     $periode = $angkatan . '/' . ($angkatan + 1);

        //     $tahunKe = $angkatan - $angkatanMin;
        //     $kenaikan = ($tahunKe < 3) ? $tahunKe * $naikPerTahun : 3 * $naikPerTahun;

        //     $nominal = $baseNominal + $kenaikan;

        //     Spp::create([
        //         'angkatan' => $angkatan,
        //         'periode' => $periode,
        //         'nominal' => $nominal,
        //         'keterangan' => 'SPP tahun ajaran ' . $angkatan,
        //     ]);
        // }

        $kelasTingkat1 = Kelas::where('tingkat', 1)->pluck('id');

        $angkatanList = Siswa::whereIn('kelas_id', $kelasTingkat1)
            ->pluck('angkatan')
            ->unique();

        $baseNominal = 400000;
        $keteranganDasar = 'SPP tahun ajaran ';

        foreach ($angkatanList as $angkatan) {
            $angkatan = (int) $angkatan;
            $periode = $angkatan . '/' . ($angkatan + 1);

            Spp::create([
                'angkatan' => $angkatan,
                'periode' => $periode,
                'nominal' => $baseNominal,
                'keterangan' => $keteranganDasar . $angkatan,
            ]);
        }
    }
}
