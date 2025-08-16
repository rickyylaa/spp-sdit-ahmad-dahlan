<?php

namespace App\Http\Controllers\Wali;

use Carbon\Carbon;
use App\Models\Siswa;
use App\Models\Tagihan;
use App\Models\Rekening;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pembayaran\WaliValidateRequest;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $waliId = AuthWali()->id;

        $siswa = Siswa::where('wali_id', AuthWali()->id)->get();
        $siswaIds = Siswa::where('wali_id', AuthWali()->id)->pluck('id');

        $tagihan = Tagihan::whereIn('siswa_id', $siswaIds)->where('status', 'belum_dibayar')->with('siswa')->orderBy('jatuh_tempo', 'ASC')->get();
        $rekening = Rekening::orderBy('id', 'ASC')->get();

        $pendingPembayaran = Pembayaran::where('wali_id', AuthWali()->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        return view('pages.wali.pembayaran', compact('siswa', 'tagihan', 'rekening', 'pendingPembayaran'));
    }

    public function store(Request $request, WaliValidateRequest $pembayaran)
    {
        try {
            DB::beginTransaction();

            $tagihan = Tagihan::find($request->tagihan_id);

            $pathFoto = 'buktis/default.png';
            if ($request->hasFile('bukti_pembayaran')) {
                $pathFoto = $request->file('bukti_pembayaran')
                    ->storeAs('buktis', $request->file('bukti_pembayaran')
                        ->hashName(), 'public');
            }

            $tanggal = now()->format('Ymd');
            $prefix = 'SPP-' . $tanggal;

            $last = \App\Models\Pembayaran::where('kode_pembayaran', 'like', "$prefix%")
                ->orderBy('kode_pembayaran', 'desc')
                ->first();

            if ($last) {
                $lastNumber = (int) substr($last->kode_pembayaran, -3);
                $nextNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
            } else {
                $nextNumber = '001';
            }

            $kode = $prefix . $nextNumber;

            Pembayaran::create([
                'kode_pembayaran' => $kode,
                'siswa_id' => $request->siswa_id,
                'tagihan_id' => $request->tagihan_id,
                'wali_id' => AuthWali()->id,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tujuan' => $request->tujuan,
                'tanggal_bayar' => $request->tanggal_bayar,
                'jumlah_bayar' => $request->jumlah_bayar,
                'bukti_pembayaran' => $pathFoto,
                'keterangan' => $request->keterangan,
                'status' => 'pending'
            ]);

            $tagihan->update(['status' => 'sudah_dibayar']);

            DB::commit();

            toastr()->success('Berhasil melakukan pembayaran!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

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
