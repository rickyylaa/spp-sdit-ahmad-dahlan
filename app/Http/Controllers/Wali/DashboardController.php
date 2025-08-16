<?php

namespace App\Http\Controllers\Wali;

use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\PDF as PDF;

class DashboardController extends Controller
{
    public function index()
    {
        $waliId = AuthWali()->id;
        $bulanTahunSekarang = Carbon::now()->translatedFormat('F Y');
        $tahunSekarang = Carbon::now()->year;

        $siswaId = Siswa::where('wali_id', $waliId)->pluck('id');
        $jumlahSiswa = $siswaId->count();

        $tagihanBelumBayar = Tagihan::whereIn('siswa_id', $siswaId)->where('bulan', $bulanTahunSekarang)->where('status', 'belum_dibayar')->sum('jumlah_tagihan');
        $tagihanSudahBayar = Tagihan::whereIn('siswa_id', $siswaId)->where('bulan', $bulanTahunSekarang)->where('status', 'sudah_dibayar')->sum('jumlah_tagihan');
        $tagihanTerdekat = Tagihan::whereIn('siswa_id', $siswaId)->where('status', 'belum_dibayar')->orderBy('jatuh_tempo', 'asc')->first();

        $totalTagihanTahunIni = Tagihan::whereIn('siswa_id', $siswaId)->whereYear('jatuh_tempo', $tahunSekarang)->where('status', 'belum_dibayar')->sum('jumlah_tagihan');
        $totalBulanIni = $tagihanBelumBayar + $tagihanSudahBayar;
        $persentaseLunas = $totalBulanIni > 0 ? round(($tagihanSudahBayar / $totalBulanIni) * 100) : 0;

        $riwayat = Pembayaran::with('siswa')->where('wali_id', $waliId)->latest()->take(5)->get();

        return view('pages.wali.dashboard', compact('jumlahSiswa', 'tagihanBelumBayar', 'tagihanSudahBayar', 'tagihanTerdekat', 'totalTagihanTahunIni', 'persentaseLunas', 'riwayat'));
    }

    public function kwitansi($kode_pembayaran)
    {
        $pembayaran = Pembayaran::with(['siswa', 'wali', 'tagihan', 'operator'])
            ->where('kode_pembayaran', $kode_pembayaran)
            ->where('wali_id', AuthWali()->id)
            ->where('status', 'diterima')
            ->firstOrFail();

        return view('pages.wali.kwitansi', compact('pembayaran'));
    }
}
