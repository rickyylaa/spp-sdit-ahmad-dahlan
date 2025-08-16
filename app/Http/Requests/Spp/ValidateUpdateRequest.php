<?php

namespace App\Http\Requests\Spp;

use App\Rules\UniquePeriode;
use App\Rules\UniqueAngkatan;
use Illuminate\Foundation\Http\FormRequest;

class ValidateUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $sppId = $this->route('spp')?->id;

        return [
            'edit_angkatan' => ['required', 'numeric', 'digits:4', new UniqueAngkatan($sppId)],
            'edit_periode' => ['required', 'string', 'max:9', new UniquePeriode($sppId)],
            'edit_nominal' => ['required', 'numeric'],
            'edit_keterangan' => ['nullable', 'string']
        ];
    }

    public function attributes(): array
    {
        return [
            'edit_angkatan' => 'Angkatan',
            'edit_periode' => 'Periode',
            'edit_nominal' => 'Nominal',
            'edit_keterangan' => 'Keterangan',
        ];
    }
}
