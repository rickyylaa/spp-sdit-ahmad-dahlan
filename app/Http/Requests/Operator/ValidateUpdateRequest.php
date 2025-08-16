<?php

namespace App\Http\Requests\Operator;

use App\Rules\UniqueNIP;
use App\Rules\UniqueNoHp;
use App\Rules\UniqueEmail;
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
        $operatorId = $this->route('operator')?->id;

        return [
            'edit_username' => ['required', 'string', 'max:100', new UniqueUsername($this->operator?->user_id)],
            'edit_password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'edit_nip' => ['required', 'digits:18', new UniqueNIP($operatorId, 'operator')],
            'edit_nama' => ['required', 'string', 'max:100'],
            'edit_no_hp' => ['required', 'digits_between:10,15', new UniqueNoHp($operatorId, 'operator')],
            'edit_email' => ['nullable', 'email', new UniqueEmail($operatorId, 'operator')],
            'edit_tempat_lahir' => ['required', 'string', 'max:100'],
            'edit_tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'edit_jenis_kelamin' => ['required', 'in:laki-laki,perempuan'],
            'edit_agama' => ['required', 'in:islam,kristen,katolik,hindu,buddha,konghucu'],
            'edit_alamat' => ['nullable', 'string', 'max:255'],
            'edit_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_username' => 'Username',
            'edit_password' => 'Password',
            'edit_nip' => 'NIP',
            'edit_nama' => 'Nama',
            'edit_no_hp' => 'Nomor HP',
            'edit_email' => 'Email',
            'edit_tempat_lahir' => 'Tempat Lahir',
            'edit_tanggal_lahir' => 'Tanggal Lahir',
            'edit_jenis_kelamin' => 'Jenis Kelamin',
            'edit_agama' => 'Agama',
            'edit_alamat' => 'Alamat',
            'edit_foto' => 'Foto',
        ];
    }
}
