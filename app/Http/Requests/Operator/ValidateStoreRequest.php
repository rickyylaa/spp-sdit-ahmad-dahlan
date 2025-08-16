<?php

namespace App\Http\Requests\Operator;

use App\Rules\UniqueNIP;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueEmail;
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
            'tambah_nip' => ['required', 'digits:18', new UniqueNIP()],
            'tambah_nama' => ['required', 'string', 'max:100'],
            'tambah_no_hp' => ['required', 'digits_between:10,15', new UniqueNoHp()],
            'tambah_email' => ['nullable', 'email', new UniqueEmail()],
            'tambah_tempat_lahir' => ['required', 'string', 'max:100'],
            'tambah_tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'tambah_jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'tambah_agama' => ['required', 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'tambah_alamat' => ['nullable', 'string', 'max:255'],
            'tambah_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_nip' => 'NIP',
            'tambah_nama' => 'Nama',
            'tambah_no_hp' => 'Nomor HP',
            'tambah_email' => 'Email',
            'tambah_tempat_lahir' => 'Tempat Lahir',
            'tambah_tanggal_lahir' => 'Tanggal Lahir',
            'tambah_jenis_kelamin' => 'Jenis Kelamin',
            'tambah_agama' => 'Agama',
            'tambah_alamat' => 'Alamat',
            'tambah_foto' => 'Foto',
        ];
    }
}
