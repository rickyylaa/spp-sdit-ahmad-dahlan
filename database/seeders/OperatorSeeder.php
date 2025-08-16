<?php

namespace Database\Seeders;

use App\Models\Operator;
use Illuminate\Database\Seeder;

class OperatorSeeder extends Seeder
{
    public function run(): void
    {
        Operator::create([
            'user_id' => 3,
            'nip' => '123456789012345671',
            'nama' => 'Sri Sudewi',
            'no_hp' => '81234567891',
            'email' => 'sudewi123@gmail.com',
            'tempat_lahir' => 'Jambi',
            'tanggal_lahir' => '1989-11-01',
            'jenis_kelamin' => 'perempuan',
            'agama' => 'islam',
            'alamat' => 'Jambi',
            'foto' => 'operators/avatar-02.png',
            'status' => 'aktif'
        ]);
    }
}
