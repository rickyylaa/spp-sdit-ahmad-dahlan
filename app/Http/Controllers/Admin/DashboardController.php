<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Wali;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\Kepsek;
use App\Models\Tagihan;
use App\Models\Operator;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Activitylog\Models\Activity;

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

        return view('pages.admin.dashboard', compact('totalKepsek', 'totalOperator', 'totalKelas', 'totalSiswa', 'totalWali', 'totalTagihan', 'jumlahTagihan'));
    }
}
