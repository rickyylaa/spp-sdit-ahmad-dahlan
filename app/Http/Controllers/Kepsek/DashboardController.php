<?php

namespace App\Http\Controllers\Kepsek;

use Carbon\Carbon;
use App\Models\Wali;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Kepsek;
use App\Models\Tagihan;
use App\Models\Operator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalWali = Wali::where('status', 'aktif')->count();
        $totalKelas = Kelas::count();
        $totalSiswa = Siswa::where('status', 'aktif')->count();
        $totalOperator = Operator::where('status', 'aktif')->count();
        $totalKepsek = Kepsek::where('status', 'aktif')->count();

        $targetBulanTahun = Carbon::now()->translatedFormat('F Y');

        $totalTagihan = Tagihan::where('status', 'belum_dibayar')
            ->where('bulan', $targetBulanTahun)
            ->count();

        $jumlahTagihan = Tagihan::where('bulan', $targetBulanTahun)
            ->sum('jumlah_tagihan');

        $jumlahBulanIni = Tagihan::where('status', 'sudah_dibayar')
            ->where('bulan', $targetBulanTahun)
            ->count();

        // Rangkuman Laporan Perbulan (sudah dibayar)
        $laporanPerbulan = Tagihan::with('siswa')
            ->where('bulan', $targetBulanTahun)
            ->where('status', 'sudah_dibayar')
            ->get()
            ->groupBy('siswa_id');

        // Rangkuman Tunggakan Perbulan (belum dibayar)
        $tunggakanPerbulan = Tagihan::with('siswa')
            ->where('bulan', $targetBulanTahun)
            ->where('status', 'belum_dibayar')
            ->get()
            ->groupBy('siswa_id');

        $pembayaranSummary = [
            'dibayar' => $laporanPerbulan->flatten()->sum('jumlah_tagihan'),
            'tunggakan' => $tunggakanPerbulan->flatten()->sum('jumlah_tagihan'),
        ];

        return view('pages.kepsek.dashboard', compact(
            'totalKepsek',
            'totalOperator',
            'totalKelas',
            'totalSiswa',
            'totalWali',
            'totalTagihan',
            'jumlahTagihan',
            'laporanPerbulan',
            'tunggakanPerbulan',
            'pembayaranSummary'
        ));
    }
}
