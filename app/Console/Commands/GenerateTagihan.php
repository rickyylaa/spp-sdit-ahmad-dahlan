<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Spp;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Console\Command;

class GenerateTagihan extends Command
{
    protected $signature = 'app:generate-tagihan';
    protected $description = 'Generate tagihan SPP untuk semua siswa';

    public function handle()
    {
        // $this->info('Memulai generate tagihan...');

        // $bulanList = [
        //     'Januari',
        //     'Februari',
        //     'Maret',
        //     'April',
        //     'Mei',
        //     'Juni',
        //     'Juli',
        //     'Agustus',
        //     'September',
        //     'Oktober',
        //     'November',
        //     'Desember'
        // ];

        // $bulanSekarang = Carbon::now()->month;
        // $tahunSekarang = Carbon::now()->year;

        // $siswaList = Siswa::with('wali')->get();

        // foreach ($siswaList as $siswa) {
        //     $spp = Spp::where('angkatan', $siswa->angkatan)->first();

        //     if (!$spp) {
        //         $this->warn("SPP untuk angkatan {$siswa->angkatan} tidak ditemukan. Dilewati.");
        //         continue;
        //     }

        //     $tahunLulus = $siswa->angkatan + 6;
        //     if ($tahunLulus < $tahunSekarang) {
        //         $this->info("Siswa ID {$siswa->id} sudah lulus. Dilewati.");
        //         continue;
        //     }

        //     foreach ($bulanList as $index => $bulan) {
        //         $indexBulan = $index + 1;
        //         $tahunJatuhTempo = $siswa->angkatan;
        //         $jatuhTempo = Carbon::create($tahunJatuhTempo, $indexBulan, 10);
        //         $bulanDenganTahun = "{$bulan} {$tahunJatuhTempo}";

        //         $exists = Tagihan::where('siswa_id', $siswa->id)
        //             ->where('spp_id', $spp->id)
        //             ->where('bulan', $bulanDenganTahun)
        //             ->exists();

        //         if ($exists) {
        //             $this->info("Tagihan bulan {$bulanDenganTahun} untuk siswa ID {$siswa->id} sudah ada, dilewati.");
        //             continue;
        //         }

        //         if ($tahunJatuhTempo < $tahunSekarang || ($tahunJatuhTempo == $tahunSekarang && $indexBulan < $bulanSekarang)) {
        //             $statusTagihan = 'sudah_dibayar';
        //         } else {
        //             $statusTagihan = 'belum_dibayar';
        //         }

        //         Tagihan::create([
        //             'siswa_id' => $siswa->id,
        //             'spp_id' => $spp->id,
        //             'jumlah_tagihan' => $spp->nominal,
        //             'bulan' => $bulanDenganTahun,
        //             'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
        //             'status' => $statusTagihan,
        //         ]);

        //         $this->info("Tagihan bulan {$bulanDenganTahun} dibuat untuk siswa ID {$siswa->id} dengan status {$statusTagihan}.");
        //     }
        // }

        // $this->info('Proses generate tagihan selesai.');

        $this->info('Memulai generate tagihan untuk siswa tingkat 1...');

        $bulanList = [
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember',
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni'
        ];

        $siswaList = Siswa::whereHas('kelas', function ($query) {
            $query->where('tingkat', 1);
        })->get();

        $bulanSekarang = Carbon::now()->month;
        $tahunSekarang = Carbon::now()->year;

        foreach ($siswaList as $siswa) {
            $spp = Spp::where('angkatan', $siswa->angkatan)->first();

            if (!$spp) {
                $this->warn("SPP untuk angkatan {$siswa->angkatan} tidak ditemukan. Dilewati.");
                continue;
            }

            foreach ($bulanList as $index => $bulan) {
                $bulanIndex = $index + 7;
                if ($bulanIndex > 12) {
                    $bulanIndex -= 12;
                    $tahunJatuhTempo = $siswa->angkatan + 1;
                } else {
                    $tahunJatuhTempo = $siswa->angkatan;
                }

                $bulanDenganTahun = "{$bulan} {$tahunJatuhTempo}";
                $jatuhTempo = Carbon::create($tahunJatuhTempo, $bulanIndex, 10);

                $exists = Tagihan::where('siswa_id', $siswa->id)
                    ->where('spp_id', $spp->id)
                    ->where('bulan', $bulanDenganTahun)
                    ->exists();

                if ($exists) {
                    $this->info("Tagihan {$bulanDenganTahun} untuk siswa ID {$siswa->id} sudah ada. Dilewati.");
                    continue;
                }

                if ($jatuhTempo->lt(Carbon::now())) {
                    $statusTagihan = 'sudah_dibayar';
                } else {
                    $statusTagihan = 'belum_dibayar';
                }

                Tagihan::create([
                    'siswa_id' => $siswa->id,
                    'spp_id' => $spp->id,
                    'jumlah_tagihan' => $spp->nominal,
                    'bulan' => $bulanDenganTahun,
                    'jatuh_tempo' => $jatuhTempo->format('Y-m-d'),
                    'status' => $statusTagihan,
                ]);

                $this->info("Tagihan {$bulanDenganTahun} dibuat untuk siswa ID {$siswa->id} dengan status {$statusTagihan}.");
            }
        }

        $this->info('Generate tagihan untuk siswa tingkat 1 selesai.');
    }
}
