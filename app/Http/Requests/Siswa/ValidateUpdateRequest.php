<?php

namespace App\Http\Requests\Siswa;

use App\Rules\UniqueNISN;
use Illuminate\Foundation\Http\FormRequest;

class ValidateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('siswa')?->id;

        return [
            'edit_kelas_id' => ['required', 'exists:kelas,id'],
            'edit_wali_id' => ['nullable', 'exists:walis,id'],
            'edit_nisn' => ['required', 'numeric', 'digits:10', new UniqueNISN($siswaId)],
            'edit_nama' => ['required', 'string', 'max:100'],
            'edit_tempat_lahir' => ['required', 'string'],
            'edit_tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'edit_jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'edit_agama' => ['required', 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'edit_angkatan' => ['required', 'numeric', 'digits:4'],
            'edit_asal_sekolah' => ['nullable', 'string'],
            'edit_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_kelas_id' => 'Kelas',
            'edit_wali_id' => 'Wali',
            'edit_nisn' => 'NISN',
            'edit_nama' => 'Nama',
            'edit_tempat_lahir' => 'Tempat Lahir',
            'edit_tanggal_lahir' => 'Tanggal Lahir',
            'edit_jenis_kelamin' => 'Jenis Kelamin',
            'edit_agama' => 'Agama',
            'edit_angkatan' => 'Angkatan',
            'edit_asal_sekolah' => 'Asal Sekolah',
            'edit_foto' => 'Foto',
        ];
    }
}
