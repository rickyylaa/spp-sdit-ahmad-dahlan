<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Tagihan;
use App\Models\Transaksi;
use App\Models\Pembayaran;
use App\Http\Controllers\Controller;

class ApiController extends Controller
{
    public function getTagihan($siswaId)
    {
        $bulanSekarang = Carbon::now()->translatedFormat('F Y');

        $tagihan = Tagihan::where('siswa_id', $siswaId)
            ->where('status', 'belum_dibayar')
            ->where('bulan', $bulanSekarang)
            ->orderBy('jatuh_tempo', 'ASC')
            ->get();

        $tagihanTerbayar = Pembayaran::whereIn('tagihan_id', $tagihan->pluck('id'))
            ->where('status', 'diterima')
            ->pluck('tagihan_id')
            ->toArray();

        $tagihan->transform(function ($item) use ($tagihanTerbayar) {
            $item->sudah_dibayar = in_array($item->id, $tagihanTerbayar);
            return $item;
        });

        return response()->json($tagihan);
    }
}
