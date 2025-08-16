<?php

namespace App\Http\Controllers\Operator;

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
        $pembayaran = Pembayaran::orderBy('id', 'DESC')->paginate(10);
        return view('pages.operator.pembayaran', compact('pembayaran'));
    }

    public function tambah(Request $request)
    {
        $siswa = Siswa::orderBy('nama', 'ASC')->get();
        $rekening = Rekening::orderBy('id')->get();

        return view('pages.operator.tambah-pembayaran', compact('siswa', 'rekening'));
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $tagihan = Tagihan::find($request->tagihan_id);
            $siswa = Siswa::find($request->siswa_id);

            $pathFoto = 'buktis/default.png';
            if ($request->hasFile('bukti_pembayaran')) {
                $pathFoto = $request->file('bukti_pembayaran')
                    ->storeAs('buktis', $request->file('bukti_pembayaran')
                        ->hashName(), 'public');
            }

            $tanggal = now()->format('Ymd');
            $prefix = 'SPP-' . $tanggal;

            $last = \App\Models\Pembayaran::where('kode_pembayaran', 'like', "$prefix%")
                ->orderBy('kode_pembayaran', 'DESC')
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
                'wali_id' => $siswa->wali_id,
                'operator_id' => AuthOperator()->id,
                'metode_pembayaran' => $request->metode_pembayaran,
                'tujuan' => $request->tujuan ?? 'tunai',
                'tanggal_bayar' => $request->tanggal_bayar,
                'jumlah_bayar' => $request->jumlah_bayar,
                'bukti_pembayaran' => $pathFoto,
                'keterangan' => $request->keterangan,
                'status' => 'diterima'
            ]);

            $tagihan->update(['status' => 'sudah_dibayar']);

            DB::commit();

            toastr()->success('Berhasil melakukan pembayaran!');
            return route('operator.pembayaran');
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function terima($id)
    {
        try {
            DB::beginTransaction();

            $pembayaran = Pembayaran::findOrFail($id);
            $pembayaran->update(['status' => 'diterima']);

            DB::commit();

            toastr()->success('Pembayaran berhasil diterima!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function data($id)
    {
        $pembayaran = Pembayaran::find($id);

        if ($pembayaran) {
            return response()->json($pembayaran);
        }

        return response()->json(['message' => 'Pembayaran tidak ditemukan'], 404);
    }

    public function tolak(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $pembayaran = Pembayaran::findOrFail($id);
            $tagihan = Tagihan::find($pembayaran->tagihan_id);

            $pembayaran->update([
                'keterangan' => $request->keterangan,
                'status' => 'ditolak'
            ]);

            $tagihan->update(['status' => 'belum_dibayar']);

            DB::commit();

            toastr()->success('Pembayaran berhasil ditolak!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function kwitansi($kode_pembayaran)
    {
        $pembayaran = Pembayaran::with(['siswa', 'wali', 'tagihan', 'operator'])
            ->where('kode_pembayaran', $kode_pembayaran)
            ->where('status', 'diterima')
            ->firstOrFail();

        return view('pages.operator.kwitansi', compact('pembayaran'));
    }
}
