<?php

namespace App\Http\Controllers\Operator;

use Carbon\Carbon;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $bulanTahun = $now->translatedFormat('F Y');
        $bulanIni = $now->format('m');
        $tahunIni = $now->format('Y');

        $belumDibayar = Tagihan::where('status', 'belum_dibayar')
            ->where('bulan', $bulanTahun)
            ->sum('jumlah_tagihan');

        $sudahDibayar = Tagihan::where('status', 'sudah_dibayar')
            ->where('bulan', $bulanTahun)
            ->sum('jumlah_tagihan');

        $pending = Pembayaran::where('status', 'pending')
            ->whereYear('tanggal_bayar', $tahunIni)
            ->whereMonth('tanggal_bayar', $bulanIni)
            ->count();

        $diterima = Pembayaran::where('status', 'diterima')
            ->whereYear('tanggal_bayar', $tahunIni)
            ->whereMonth('tanggal_bayar', $bulanIni)
            ->count();

        $data = DB::table('tagihans')
            ->selectRaw("RIGHT(bulan, 4) as tahun, SUM(jumlah_tagihan)/1000000 as total")
            ->where('status', 'sudah_dibayar')
            ->groupBy(DB::raw("RIGHT(bulan, 4)"))
            ->orderBy('tahun', 'ASC')
            ->get();

        $tahun = $data->pluck('tahun');
        $total = $data->pluck('total');

        return view('pages.operator.dashboard', compact('belumDibayar', 'sudahDibayar', 'pending', 'diterima', 'tahun', 'total'));
    }
}
