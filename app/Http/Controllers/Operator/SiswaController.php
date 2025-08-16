<?php

namespace App\Http\Controllers\Operator;

use App\Models\Wali;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Siswa\ValidateStoreRequest;
use App\Http\Requests\Siswa\ValidateUpdateRequest;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nisn', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%")
                    ->orWhere('tempat_lahir', 'like', "%{$cari}%")
                    ->orWhere('tanggal_lahir', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%")
                    ->orWhere('angkatan', 'like', "%{$cari}%");
            });
        }

        $siswa = $query->orderBy('id', 'DESC')->paginate(50);
        $siswa->appends($request->only('cari'));

        return view('pages.operator.siswa', compact('siswa'));
    }
}
