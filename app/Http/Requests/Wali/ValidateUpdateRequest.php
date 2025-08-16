<?php

namespace App\Http\Requests\Wali;

use App\Rules\UniqueNIK;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueUsername;
use Illuminate\Foundation\Http\FormRequest;

class ValidateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $waliId = is_object($this->wali) ? $this->wali->id : $this->wali;

        return [
            'edit_username' => ['required', 'string', 'max:100', new UniqueUsername($this->wali?->user_id)],
            'edit_password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'edit_nik' => ['required', 'digits:16', new UniqueNIK($waliId)],
            'edit_nama' => ['required', 'string', 'max:100'],
            'edit_no_hp' => ['required', 'digits_between:10,15', new UniqueNoHp($waliId, 'wali')],
            'edit_jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'edit_agama' => ['required', 'in:islam,kristen,katolik,hindu,budha,konghucu'],
            'edit_alamat' => ['required', 'string'],
            'edit_pekerjaan' => ['required', 'string', 'max:100'],
            'edit_hubungan' => ['required', 'in:ayah,ibu,wali,lainnya'],
            'edit_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_nik' => 'NIK',
            'edit_nama' => 'Nama',
            'edit_no_hp' => 'Nomor Hp',
            'edit_jenis_kelamin' => 'Jenis Kelamin',
            'edit_agama' => 'Agama',
            'edit_alamat' => 'Alamat',
            'edit_pekerjaan' => 'Pekerjaan',
            'edit_hubungan' => 'Hubungan',
            'edit_foto' => 'Foto',
        ];
    }
}
