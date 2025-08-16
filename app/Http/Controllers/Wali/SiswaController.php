<?php

namespace App\Http\Controllers\Wali;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::where('wali_id', AuthWali()->id);

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nama', 'like', "%$cari%")
                    ->orWhere('nisn', 'like', "%$cari%");
            });
        }

        $siswa = $query->get();

        return view('pages.wali.siswa', compact('siswa'));
    }
}
