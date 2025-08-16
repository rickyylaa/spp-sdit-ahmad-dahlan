<?php

namespace App\Http\Controllers\Kepsek;

use App\Models\Tagihan;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $bulanOptions = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];

        $tahunOptions = Tagihan::selectRaw('SUBSTRING_INDEX(bulan, " ", -1) as tahun')
            ->distinct()
            ->orderBy('tahun', 'desc')
            ->pluck('tahun', 'tahun');

        $statusOptions = [
            'belum_dibayar' => 'Belum Dibayar',
            'sudah_dibayar' => 'Sudah Dibayar'
        ];

        $tagihans = collect();
        $total = 0;
        $hasFilter = false;

        if ($request->has('bulan') || $request->has('tahun') || $request->has('status')) {
            $hasFilter = true;

            $query = Tagihan::with(['siswa', 'spp'])
                ->when($request->bulan, function ($query) use ($request) {
                    $query->where('bulan', 'LIKE', $request->bulan . '%');
                })
                ->when($request->tahun, function ($query) use ($request) {
                    $query->where('bulan', 'LIKE', '%' . $request->tahun);
                })
                ->when($request->status, function ($query) use ($request) {
                    $query->where('status', $request->status);
                });

            $tagihans = $query->latest()->get();

            if ($request->status) {
                $total = $tagihans->sum('jumlah_tagihan');
            } else {
                $total = $tagihans->where('status', 'sudah_dibayar')->sum('jumlah_tagihan');
            }
        }

        return view('pages.kepsek.laporan', compact(
            'bulanOptions',
            'tahunOptions',
            'statusOptions',
            'tagihans',
            'total',
            'hasFilter'
        ));
    }

    public function export(Request $request)
    {
        if (!$request->has('bulan') && !$request->has('tahun') && !$request->has('status')) {
            return redirect()->route('kepsek.laporan')
                ->with('error', 'Harap terapkan filter terlebih dahulu sebelum export');
        }

        $query = Tagihan::with(['siswa', 'spp'])
            ->when($request->bulan, function ($query) use ($request) {
                $query->where('bulan', 'LIKE', $request->bulan . '%');
            })
            ->when($request->tahun, function ($query) use ($request) {
                $query->where('bulan', 'LIKE', '%' . $request->tahun);
            })
            ->when($request->status, function ($query) use ($request) {
                $query->where('status', $request->status);
            });

        $tagihans = $query->latest()->get();

        $total = $request->status
            ? $tagihans->sum('jumlah_tagihan')
            : $tagihans->where('status', 'sudah_dibayar')->sum('jumlah_tagihan');

        $data = [
            'date' => [
                now()->startOfMonth()->translatedFormat('d F Y'),
                now()->endOfMonth()->translatedFormat('d F Y')
            ],
            'laporan' => $tagihans->map(function ($tagihan) {
                return (object) [
                    'kode_pembayaran' => 'INV-' . str_pad($tagihan->id, 6, '0', STR_PAD_LEFT),
                    'siswa' => (object) ['nama' => $tagihan->siswa->nama ?? 'N/A'],
                    'bulan' => $tagihan->bulan,
                    'periode' => $tagihan->spp->periode ?? '-',
                    'tanggal_bayar' => $tagihan->updated_at,
                    'jumlah_bayar' => $tagihan->jumlah_tagihan
                ];
            }),
            'total' => $total
        ];

        return view('pages.kepsek.pdf', $data);
    }
}
