<?php

namespace Database\Seeders;

use App\Models\Kepsek;
use Illuminate\Database\Seeder;

class KepsekSeeder extends Seeder
{
    public function run(): void
    {
        Kepsek::create([
            'user_id' => 2,
            'nip' => '123456789012345670',
            'nama' => 'Wahidin Harahap, S.Pd, M.Pd',
            'no_hp' => '81234567890',
            'email' => 'wahidin123@gmail.com',
            'tempat_lahir' => 'Jambi',
            'tanggal_lahir' => '1984-08-24',
            'jenis_kelamin' => 'laki-laki',
            'agama' => 'islam',
            'jabatan' => 'Kepala Sekolah',
            'alamat' => 'Jambi',
            'foto' => 'kepseks/avatar-01.png',
            'status' => 'aktif'
        ]);
    }
}
