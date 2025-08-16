<?php

namespace App\Http\Requests\Spp;

use App\Rules\UniquePeriode;
use App\Rules\UniqueAngkatan;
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
            'tambah_angkatan' => ['required', 'numeric', 'digits:4', new UniqueAngkatan()],
            'tambah_periode' => ['required', 'string', 'max:9', new UniquePeriode()],
            'tambah_nominal' => ['required', 'numeric'],
            'tambah_keterangan' => ['nullable', 'string']
        ];
    }

    public function attributes(): array
    {
        return [
            'tambah_angkatan' => 'Angkatan',
            'tambah_periode' => 'Periode',
            'tambah_nominal' => 'Nominal',
            'tambah_keterangan' => 'Keterangan',
        ];
    }
}
