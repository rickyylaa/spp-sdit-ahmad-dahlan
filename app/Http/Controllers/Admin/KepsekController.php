<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Kepsek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\Kepsek\ValidateStoreRequest;
use App\Http\Requests\Kepsek\ValidateUpdateRequest;

class KepsekController extends Controller
{
    public function index(Request $request)
    {
        $query = Kepsek::query();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nip', 'like', "%{$cari}%")
                    ->orWhere('nama', 'like', "%{$cari}%")
                    ->orWhere('no_hp', 'like', "%{$cari}%")
                    ->orWhere('email', 'like', "%{$cari}%")
                    ->orWhere('tempat_lahir', 'like', "%{$cari}%")
                    ->orWhere('tanggal_lahir', 'like', "%{$cari}%")
                    ->orWhere('jenis_kelamin', 'like', "%{$cari}%")
                    ->orWhere('agama', 'like', "%{$cari}%")
                    ->orWhere('jabatan', 'like', "%{$cari}%")
                    ->orWhere('alamat', 'like', "%{$cari}%")
                    ->orWhere('status', 'like', "%{$cari}%");
            });
        }

        $kepsek = $query->orderBy('id', 'ASC')->paginate(10);
        $kepsek->appends($request->only('cari'));

        return view('pages.admin.kepsek', compact('kepsek'));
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
                    ->storeAs('kepseks', $request->file('tambah_foto')->hashName(), 'public');
            }

            $username = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);
            $password = strtolower(strtok($request->tambah_nama, ' ')) . rand(100, 999);

            $user = User::create([
                'username' => $username,
                'password' => Hash::make($password)
            ]);

            Kepsek::create([
                'user_id' => $user->id,
                'nip' => $request->tambah_nip,
                'nama' => $request->tambah_nama,
                'no_hp' => $request->tambah_no_hp,
                'email' => $request->tambah_email,
                'tempat_lahir' => $request->tambah_tempat_lahir,
                'tanggal_lahir' => $request->tambah_tanggal_lahir,
                'jenis_kelamin' => $request->tambah_jenis_kelamin,
                'agama' => $request->tambah_agama,
                'jabatan' => 'Kepala Sekolah',
                'alamat' => $request->tambah_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Kepala Sekolah berhasil ditambahkan!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }

    public function edit($id)
    {
        $kepsek = Kepsek::with('user')->find($id);

        if ($kepsek) {
            return response()->json($kepsek);
        }

        return response()->json(['message' => 'Kepala Sekolah tidak ditemukan'], 404);
    }

    public function update(ValidateUpdateRequest $request, Kepsek $kepsek)
    {
        try {
            DB::beginTransaction();

            $fotoPath = $kepsek->foto;
            if ($request->hasFile('edit_foto') && $request->file('edit_foto')->isValid()) {
                $defaultAvatars = [
                    'avatars/avatar-01.png',
                    'avatars/avatar-02.png'
                ];
                if ($kepsek->foto && !in_array($kepsek->foto, $defaultAvatars) && file_exists(public_path('storage/' . $kepsek->foto))) {
                    unlink(public_path('storage/' . $kepsek->foto));
                }
                $fotoPath = $request->file('edit_foto')->storeAs('kepseks', $request->file('edit_foto')->hashName(), 'public');
            } else {
                if (in_array($kepsek->foto, ['avatars/avatar-01.png', 'avatars/avatar-02.png'])) {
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

            $kepsek->user()->update($userData);

            $kepsek->update([
                'nip' => $request->edit_nip,
                'nama' => $request->edit_nama,
                'no_hp' => $request->edit_no_hp,
                'email' => $request->edit_email,
                'tempat_lahir' => $request->edit_tempat_lahir,
                'tanggal_lahir' => $request->edit_tanggal_lahir,
                'jenis_kelamin' => $request->edit_jenis_kelamin,
                'agama' => $request->edit_agama,
                'alamat' => $request->edit_alamat,
                'foto' => $fotoPath
            ]);

            DB::commit();

            toastr()->success('Kepala Sekolah berhasil diperbarui!');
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

            $kepsek = Kepsek::findOrFail($id);
            $kepsek->delete();

            DB::commit();

            toastr()->success('Kepala Sekolah berhasil dihapus!');
            return back();
        } catch (\Exception $e) {
            DB::rollBack();

            sweetalert()->error('Terjadi kesalahan');
            return back();
        }
    }
}
