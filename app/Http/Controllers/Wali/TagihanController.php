<?php

namespace App\Http\Controllers\Wali;

use App\Models\Tagihan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TagihanController extends Controller
{
    public function index(Request $request)
    {
        $wali_id = AuthWali()->id;
        $status = $request->query('status');
        $cari = $request->query('cari');

        $tagihanQuery = Tagihan::whereIn('siswa_id', function ($query) use ($wali_id) {
            $query->select('id')
                ->from('siswas')
                ->where('wali_id', $wali_id);
        })->with('siswa');

        if ($status) {
            $tagihanQuery->where('status', $status);
        }

        if ($cari) {
            $tagihanQuery->whereHas('siswa', function ($query) use ($cari) {
                $query->where('nama', 'like', '%' . $cari . '%')
                    ->orWhere('nisn', 'like', '%' . $cari . '%');
            });
        }

        $tagihan = $tagihanQuery->get();

        return view('pages.wali.tagihan', compact('tagihan', 'status', 'cari'));
    }
}
