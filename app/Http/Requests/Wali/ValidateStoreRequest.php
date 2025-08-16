<?php

namespace App\Http\Requests\Wali;

use App\Rules\UniqueNIK;
use App\Rules\UniqueNoHp;
use Illuminate\Foundation\Http\FormRequest;

class ValidateStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tambah_nik' => ['required', 'digits:16', new UniqueNIK()],
            'tambah_nama' => ['required', 'string', 'max:100'],
            'tambah_no_hp' => ['required', 'digits_between:10,15', new UniqueNoHp()],
            'tambah_jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'tambah_agama' => ['required', 'in:islam,kristen,katolik,hindu,budha,konghucu'],
            'tambah_alamat' => ['required', 'string'],
            'tambah_pekerjaan' => ['required', 'string', 'max:100'],
            'tambah_hubungan' => ['required', 'in:ayah,ibu,wali,lainnya'],
            'tambah_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_nik' => 'NIK',
            'tambah_nama' => 'Nama',
            'tambah_no_hp' => 'Nomor Hp',
            'tambah_jenis_kelamin' => 'Jenis Kelamin',
            'tambah_agama' => 'Agama',
            'tambah_alamat' => 'Alamat',
            'tambah_pekerjaan' => 'Pekerjaan',
            'tambah_hubungan' => 'Hubungan',
            'tambah_foto' => 'Foto',
        ];
    }
}
