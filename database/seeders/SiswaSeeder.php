<?php

namespace Database\Seeders;

use Carbon\Carbon;
use App\Models\Wali;
use App\Models\Kelas;
use App\Models\Siswa;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // $faker = Faker::create('id_ID');
        // $tahunSekarang = date('Y');

        // $walis = Wali::all();
        // $kelasList = Kelas::pluck('id')->toArray();

        // for ($i = 0; $i < 400; $i++) {
        //     $wali = $walis->random();

        //     $angkatan = $faker->numberBetween($tahunSekarang - 5, $tahunSekarang);

        //     $umurMasuk = $faker->numberBetween(6, 7);
        //     $tahunLahir = $angkatan - $umurMasuk;
        //     $tanggalLahir = Carbon::createFromDate($tahunLahir, rand(1, 12), rand(1, 28));

        //     $jenisKelamin = $faker->randomElement(['laki-laki', 'perempuan']);
        //     $namaLengkap = $faker->name($jenisKelamin === 'laki-laki' ? 'male' : 'female');
        //     $nama = preg_replace('/\s+[A-Z][a-zA-Z\.]{1,10}$/', '', $namaLengkap);

        //     $kelasKe = $tahunSekarang - $angkatan + 1;

        //     if ($kelasKe > 6) {
        //         $kelasKe = 6;
        //     } elseif ($kelasKe < 1) {
        //         $kelasKe = 1;
        //     }

        //     $kelasId = Kelas::where('tingkat', $kelasKe)->inRandomOrder()->first()->id ?? $kelasList[array_rand($kelasList)];
        //     $nisn = $faker->unique()->numerify('##########');

        //     $foto = $jenisKelamin === 'laki-laki'
        //         ? 'siswas/avatar-01.png'
        //         : 'siswas/avatar-02.png';

        //     Siswa::create([
        //         'kelas_id' => $kelasId,
        //         'wali_id' => $wali->id,
        //         'nisn' => $nisn,
        //         'nama' => $nama,
        //         'tempat_lahir' => $faker->city,
        //         'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
        //         'jenis_kelamin' => $jenisKelamin,
        //         'agama' => 'islam',
        //         'angkatan' => $angkatan,
        //         'foto' => $foto,
        //         'status' => 'aktif'
        //     ]);

        //     $kelas = Kelas::find($kelasId);
        //     if ($kelas) {
        //         $kelas->increment('isi_kelas');
        //     }
        // }

        // Siswa::create([
        //     'kelas_id' => 1,
        //     'wali_id' => 1,
        //     'nisn' => 1234567890,
        //     'nama' => 'Rezky Sabian',
        //     'tempat_lahir' => 'Jambi',
        //     'tanggal_lahir' => '2019-05-12',
        //     'jenis_kelamin' => 'laki-laki',
        //     'agama' => 'islam',
        //     'angkatan' => '2025',
        //     'foto' => 'siswas/avatar-01.png',
        //     'status' => 'aktif'
        // ]);

        $faker = Faker::create('id_ID');
        $tahunSekarang = date('Y');

        $walis = Wali::all();
        $kelasList = Kelas::all();

        $jumlahSiswa = 50;
        $jumlahKelas = $kelasList->count();
        $siswaPerKelas = intdiv($jumlahSiswa, $jumlahKelas);

        $kelasIndex = 0;

        foreach ($kelasList as $kelas) {
            for ($i = 0; $i < $siswaPerKelas; $i++) {
                $wali = $walis->random();

                $angkatan = $faker->numberBetween($tahunSekarang - 1, $tahunSekarang);
                $umurMasuk = $faker->numberBetween(6, 7);
                $tahunLahir = $angkatan - $umurMasuk;
                $tanggalLahir = Carbon::createFromDate($tahunLahir, rand(1, 12), rand(1, 28));

                $jenisKelamin = $faker->randomElement(['laki-laki', 'perempuan']);
                $namaLengkap = $faker->name($jenisKelamin === 'laki-laki' ? 'male' : 'female');
                $nama = preg_replace('/\s+[A-Z][a-zA-Z\.]{1,10}$/', '', $namaLengkap);

                $foto = $jenisKelamin === 'laki-laki'
                    ? 'siswas/avatar-01.png'
                    : 'siswas/avatar-02.png';

                Siswa::create([
                    'kelas_id' => $kelas->id,
                    'wali_id' => $wali->id,
                    'nisn' => $faker->unique()->numerify('##########'),
                    'nama' => $nama,
                    'tempat_lahir' => $faker->city,
                    'tanggal_lahir' => $tanggalLahir->format('Y-m-d'),
                    'jenis_kelamin' => $jenisKelamin,
                    'agama' => 'islam',
                    'angkatan' => $angkatan,
                    'foto' => $foto,
                    'status' => 'aktif'
                ]);

                $kelas->increment('isi_kelas');
            }
        }

        Siswa::create([
            'kelas_id' => 1,
            'wali_id' => 1,
            'nisn' => 1234567890,
            'nama' => 'Rezky Sabian',
            'tempat_lahir' => 'Jambi',
            'tanggal_lahir' => '2019-05-12',
            'jenis_kelamin' => 'laki-laki',
            'agama' => 'islam',
            'angkatan' => '2025',
            'foto' => 'siswas/avatar-01.png',
            'status' => 'aktif'
        ]);
    }
}
