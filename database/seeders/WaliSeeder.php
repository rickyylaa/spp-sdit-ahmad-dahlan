<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Wali;
use App\Models\Siswa;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WaliSeeder extends Seeder
{
    public function run(): void
    {
        // Wali::create([
        //     'user_id' => 4,
        //     'nik' => '1234567890123456',
        //     'nama' => 'Ayah Wali',
        //     'no_hp' => '81234567892',
        //     'jenis_kelamin' => 'laki-laki',
        //     'agama' => 'islam',
        //     'alamat' => 'Pulau Pandan',
        //     'pekerjaan' => 'Tidak Bekerja',
        //     'hubungan' => 'ayah',
        //     'foto' => 'walis/avatar-01.png',
        //     'status' => 'aktif'
        // ]);

        // $faker = Faker::create('id_ID');

        // $pekerjaanList = [
        //     'Tidak Bekerja',
        //     'Petani/Nelayan',
        //     'Buruh',
        //     'Karyawan Swasta',
        //     'Pegawai Negeri (PNS/TNI/Polri)',
        //     'Wiraswasta',
        //     'Guru/Dosen',
        //     'Tenaga Kesehatan',
        //     'Ibu Rumah Tangga',
        //     'Pensiunan',
        //     'Lainnya'
        // ];

        // for ($i = 0; $i < 200; $i++) {
        //     $jenisKelamin = $faker->randomElement(['laki-laki', 'perempuan']);
        //     $namaLengkap = $faker->name($jenisKelamin === 'laki-laki' ? 'male' : 'female');
        //     $nama = preg_replace('/\s+[A-Z][a-zA-Z\.]{1,10}$/', '', $namaLengkap);

        //     $firstName = explode(' ', $nama)[0];
        //     $username = strtolower(preg_replace('/[^a-zA-Z]/', '', $firstName)) . rand(100, 999);

        //     $foto = $jenisKelamin === 'laki-laki'
        //         ? 'siswas/avatar-01.png'
        //         : 'siswas/avatar-02.png';

        //     $user = User::create([
        //         'username' => $username,
        //         'password' => Hash::make('1'),
        //         'role' => 'wali'
        //     ]);

        //     Wali::create([
        //         'user_id' => $user->id,
        //         'nik' => $faker->numerify('3204############'),
        //         'nama' => $nama,
        //         'jenis_kelamin' => $jenisKelamin,
        //         'agama' => 'islam',
        //         'no_hp' => '8' . $faker->numerify(str_repeat('#', 12)),
        //         'alamat' => $faker->address(),
        //         'pekerjaan' => $faker->randomElement($pekerjaanList),
        //         'hubungan' => $faker->randomElement(['ayah', 'ibu', 'wali']),
        //         'foto' => $foto,
        //         'status' => 'aktif'
        //     ]);
        // }

        Wali::create([
            'user_id' => 4,
            'nik' => '1234567890123456',
            'nama' => 'Ayah Wali',
            'no_hp' => '81234567892',
            'jenis_kelamin' => 'laki-laki',
            'agama' => 'islam',
            'alamat' => 'Pulau Pandan',
            'pekerjaan' => 'Tidak Bekerja',
            'hubungan' => 'ayah',
            'foto' => 'walis/avatar-01.png',
            'status' => 'aktif'
        ]);

        $faker = Faker::create('id_ID');

        $pekerjaanList = [
            'Tidak Bekerja',
            'Petani/Nelayan',
            'Buruh',
            'Karyawan Swasta',
            'Pegawai Negeri (PNS/TNI/Polri)',
            'Wiraswasta',
            'Guru/Dosen',
            'Tenaga Kesehatan',
            'Ibu Rumah Tangga',
            'Pensiunan',
            'Lainnya'
        ];

        for ($i = 0; $i < 50; $i++) {
            $jenisKelamin = $faker->randomElement(['laki-laki', 'perempuan']);
            $namaLengkap = $faker->name($jenisKelamin === 'laki-laki' ? 'male' : 'female');
            $nama = preg_replace('/\s+[A-Z][a-zA-Z\.]{1,10}$/', '', $namaLengkap);

            $firstName = explode(' ', $nama)[0];
            $username = strtolower(preg_replace('/[^a-zA-Z]/', '', $firstName)) . rand(100, 999);

            $foto = $jenisKelamin === 'laki-laki'
                ? 'walis/avatar-01.png'
                : 'walis/avatar-02.png';

            $user = User::create([
                'username' => $username,
                'password' => Hash::make('1'),
                'role' => 'wali'
            ]);

            Wali::create([
                'user_id' => $user->id,
                'nik' => $faker->numerify('3204############'),
                'nama' => $nama,
                'jenis_kelamin' => $jenisKelamin,
                'agama' => 'islam',
                'no_hp' => '8' . $faker->numerify(str_repeat('#', 11)),
                'alamat' => $faker->address(),
                'pekerjaan' => $faker->randomElement($pekerjaanList),
                'hubungan' => $faker->randomElement(['ayah', 'ibu', 'wali']),
                'foto' => $foto,
                'status' => 'aktif'
            ]);
        }
    }
}
