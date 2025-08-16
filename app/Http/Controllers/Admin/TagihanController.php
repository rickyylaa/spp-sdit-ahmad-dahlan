<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Spp;
use App\Models\Siswa;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $tagihanQuery = Tagihan::with(['siswa', 'spp']);

        $hasFilter = $request->angkatan || $request->periode || $request->bulan;

        if ($hasFilter) {
            $tagihanQuery->when($request->angkatan, function ($q) use ($request) {
                $q->whereHas('spp', function ($q2) use ($request) {
                    $q2->where('angkatan', $request->angkatan);
                });
            })->when($request->periode, function ($q) use ($request) {
                $q->whereHas('spp', function ($q2) use ($request) {
                    $q2->where('periode', $request->periode);
                });
            })->when($request->bulan, function ($q) use ($request) {
                $q->where('bulan', $request->bulan);
            });
        }

        if ($request->filled('cari')) {
            $tagihanQuery->whereHas('siswa', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->cari . '%')
                    ->orWhere('nisn', 'like', '%' . $request->cari . '%')
                    ->orWhere('angkatan', 'like', '%' . $request->cari . '%');
            });
        }

        if ($request->filled('status')) {
            $tagihanQuery->where('status', $request->status);
        }

        $tagihan = $tagihanQuery->latest()->get();

        $dataFilter = [];
        $spps = Spp::with('tagihan')->get();
        foreach ($spps as $spp) {
            $bulanList = $spp->tagihan->pluck('bulan')->unique()->values();

            $dataFilter[$spp->angkatan][] = [
                'periode' => $spp->periode,
                'bulan' => $bulanList,
            ];
        }

        $angkatanList = array_keys($dataFilter);

        $spp = Spp::orderBy('id', 'DESC')->get();
        $siswa = Siswa::orderBy('id', 'DESC')->get();

        return view('pages.admin.tagihan', compact('tagihan', 'angkatanList', 'dataFilter', 'spp', 'siswa'));
    }


    public function keseluruhan(Request $request)
    {
        $request->validate([
            'spp_id' => 'required|exists:spps,id'
        ]);

        try {
            DB::beginTransaction();

            $spp = Spp::findOrFail($request->spp_id);
            $tahun = substr($spp->periode, -4);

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

            $bulanToAngka = [
                'Januari' => '01',
                'Februari' => '02',
                'Maret' => '03',
                'April' => '04',
                'Mei' => '05',
                'Juni' => '06',
                'Juli' => '07',
                'Agustus' => '08',
                'September' => '09',
                'Oktober' => '10',
                'November' => '11',
                'Desember' => '12'
            ];

            $siswas = Siswa::where('angkatan', $spp->angkatan)->get();

            foreach ($siswas as $siswa) {
                foreach ($bulanList as $bulan) {
                    $bulanTahun = "$bulan $tahun";

                    $bulanAngka = $bulanToAngka[$bulan];
                    $jatuhTempo = Carbon::createFromFormat('Y-m-d', "$tahun-$bulanAngka-10");

                    $existing = Tagihan::where('spp_id', $spp->id)
                        ->where('siswa_id', $siswa->id)
                        ->where('bulan', $bulanTahun)
                        ->exists();

                    if (!$existing) {
                        Tagihan::create([
                            'spp_id' => $spp->id,
                            'siswa_id' => $siswa->id,
                            'bulan' => $bulanTahun,
                            'jumlah_tagihan' => $spp->nominal,
                            'status' => 'belum_dibayar',
                            'jatuh_tempo' => $jatuhTempo,
                        ]);
                    }
                }
            }

            DB::commit();

            toastr()->success('Tagihan berhasil digenerate!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function siswaTertentu(Request $request)
    {
        $request->validate([
            'spp_id' => 'required|exists:spps,id',
            'siswa_id' => 'required|exists:siswas,id'
        ]);

        try {
            DB::beginTransaction();

            $spp = Spp::findOrFail($request->spp_id);
            $siswa = Siswa::findOrFail($request->siswa_id);
            $tahun = substr($spp->periode, -4);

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

            $bulanToAngka = [
                'Januari' => '01',
                'Februari' => '02',
                'Maret' => '03',
                'April' => '04',
                'Mei' => '05',
                'Juni' => '06',
                'Juli' => '07',
                'Agustus' => '08',
                'September' => '09',
                'Oktober' => '10',
                'November' => '11',
                'Desember' => '12'
            ];

            foreach ($bulanList as $bulan) {
                $bulanTahun = "$bulan $tahun";

                $bulanAngka = $bulanToAngka[$bulan];
                $jatuhTempo = Carbon::createFromFormat('Y-m-d', "$tahun-$bulanAngka-10");

                $existing = Tagihan::where('spp_id', $spp->id)
                    ->where('siswa_id', $siswa->id)
                    ->where('bulan', $bulanTahun)
                    ->exists();

                if (!$existing) {
                    Tagihan::create([
                        'spp_id' => $spp->id,
                        'siswa_id' => $siswa->id,
                        'bulan' => $bulanTahun,
                        'jumlah_tagihan' => $spp->nominal,
                        'status' => 'belum_dibayar',
                        'jatuh_tempo' => $jatuhTempo
                    ]);
                }
            }

            DB::commit();

            toastr()->success('Tagihan berhasil digenerate!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
