<?php

namespace App\Http\Controllers\Admin;

use App\Models\Spp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Spp\ValidateStoreRequest;
use App\Http\Requests\Spp\ValidateUpdateRequest;

class SppController extends Controller
{
    public function index(Request $request)
    {
        $query = Spp::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('angkatan', 'like', "%{$cari}%")
                    ->orWhere('periode', 'like', "%{$cari}%")
                    ->orWhere('nominal', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%");
            });
        }

        $spp = $query->orderBy('id', 'ASC')->paginate(10);
        $spp->appends($request->only('cari'));

        return view('pages.admin.spp', compact('spp'));
    }

    public function store(ValidateStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            Spp::create([
                'angkatan' => $request->tambah_angkatan,
                'periode' => $request->tambah_periode,
                'nominal' => $request->tambah_nominal,
                'keterangan' => $request->tambah_keterangan
            ]);

            DB::commit();

            toastr()->success('Spp berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit($id)
    {
        $spp = Spp::find($id);

        if ($spp) {
            return response()->json($spp);
        }

        return response()->json(['message' => 'Spp tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Spp $spp)
    {
        try {
            DB::beginTransaction();

            $spp->update([
                'angkatan' => $request->edit_angkatan,
                'periode' => $request->edit_periode,
                'nominal' => $request->edit_nominal,
                'keterangan' => $request->edit_keterangan
            ]);

            DB::commit();

            toastr()->success('Spp berhasil diperbarui!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $spp = Spp::findOrFail($id);
            $spp->delete();

            DB::commit();

            toastr()->success('Spp berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
