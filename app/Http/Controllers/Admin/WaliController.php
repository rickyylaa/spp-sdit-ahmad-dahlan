<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Wali;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Wali\ValidateStoreRequest;
use App\Http\Requests\Wali\ValidateUpdateRequest;

class WaliController extends Controller
{
    public function index(Request $request)
    {
        $query = Wali::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nik', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%")
                    ->orWhere('agama', 'like', "%{$cari}%")
                    ->orWhere('pekerjaan', 'like', "%{$cari}%")
                    ->orWhere('hubungan', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%")
                    ->orWhere('status', 'like', "%{$cari}%");
            });
        }

        $wali = $query->orderBy('id', 'DESC')->paginate(10);
        $wali->appends($request->only('cari'));

        return view('pages.admin.wali', compact('wali'));
    }

    public function store(ValidateStoreRequest $request)
    {
        try {
            DB::beginTransaction();

            $jenisKelamin = $request->tambah_jenis_kelamin;
            $fotoPath = match ($jenisKelamin) {
                'laki-laki' => 'avatars/avatar-01.png',
                'perempuan' => 'avatars/avatar-02.png'
            };

            if ($request->hasFile('tambah_foto') && $request->file('tambah_foto')->isValid()) {
                $fotoPath = $request->file('tambah_foto')
                    ->storeAs('walis', $request->file('tambah_foto')->hashName(), 'public');
            }

            $username = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);
            $password = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);

            $user = User::create([
                'username' => $username,
                'password' => Hash::make($password)
            ]);

            Wali::create([
                'user_id' => $user->id,
                'nik' => $request->tambah_nik,
                'nama' => $request->tambah_nama,
                'no_hp' => $request->tambah_no_hp,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'agama' => $request->tambah_agama,
                'pekerjaan' => $request->tambah_pekerjaan,
                'hubungan' => $request->tambah_hubungan,
                'alamat' => $request->tambah_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Wali berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit($id)
    {
        $wali = Wali::with('user')->find($id);

        if ($wali) {
            return response()->json($wali);
        }

        return response()->json(['message' => 'Wali tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Wali $wali)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $wali->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($wali->foto && !in_array($wali->foto, $defaultAvatars) && file_exists(public_path('storage/' . $wali->foto))) {
                    unlink(public_path('storage/' . $wali->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('walis', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($wali->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
                    $jenisKelamin = $request->edit_jenis_kelamin;
                    $fotoPath = match ($jenisKelamin) {
                        'laki-laki' => 'avatars/avatar-01.png',
                        'perempuan' => 'avatars/avatar-02.png'
                    };
                }
            }

            $userData = ['username' => $request->edit_username];

            if ($request->edit_password) {
                $userData['password'] = Hash::make($request->edit_password);
            }

            $wali->user()->update($userData);

            $wali->update([
                'nik' => $request->edit_nik,
                'nama' => $request->edit_nama,
                'no_hp' => $request->edit_no_hp,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'agama' => $request->edit_agama,
                'pekerjaan' => $request->edit_pekerjaan,
                'hubungan' => $request->edit_hubungan,
                'alamat' => $request->edit_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Wali berhasil diperbarui!');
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

            $wali = Wali::findOrFail($id);
            $wali->delete();

            DB::commit();

            toastr()->success('Wali berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
