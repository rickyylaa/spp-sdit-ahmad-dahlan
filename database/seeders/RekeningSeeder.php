<?php

namespace Database\Seeders;

use App\Models\Rekening;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RekeningSeeder extends Seeder
{
    public function run(): void
    {
        Rekening::create([
            'nama_bank' => 'bca',
            'pemilik_akun' => 'YAYASAN SDIT AHMAD DAHLAN',
            'rekening_akun' => '1234567890',
            'foto' => 'rekenings/bca.png'
        ]);

        Rekening::create([
            'nama_bank' => 'bri',
            'pemilik_akun' => 'YAYASAN SDIT AHMAD DAHLAN',
            'rekening_akun' => '1234567890',
            'foto' => 'rekenings/bri.png'
        ]);

        Rekening::create([
            'nama_bank' => 'bni',
            'pemilik_akun' => 'YAYASAN SDIT AHMAD DAHLAN',
            'rekening_akun' => '1234567890',
            'foto' => 'rekenings/bni.png'
        ]);

        Rekening::create([
            'nama_bank' => 'mandiri',
            'pemilik_akun' => 'YAYASAN SDIT AHMAD DAHLAN',
            'rekening_akun' => '1234567890',
            'foto' => 'rekenings/mandiri.png'
        ]);

        Rekening::create([
            'nama_bank' => 'ovo',
            'pemilik_akun' => 'YAYASAN SDIT AHMAD DAHLAN',
            'rekening_akun' => '1234567890',
            'foto' => 'rekenings/ovo.png'
        ]);
    }
}
