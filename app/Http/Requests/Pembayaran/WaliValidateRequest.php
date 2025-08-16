<?php

namespace App\Http\Requests\Pembayaran;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class WaliValidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tagihan_id' => ['required', 'exists:tagihans,id'],
            'siswa_id' => ['required', 'exists:tagihans,id'],
            'metode_pembayaran' => ['required', 'in:tunai,transfer,qris'],
            'tanggal_bayar' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_bayar' => ['required', 'numeric'],
            'tujuan' => ['nullable', 'string'],
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,gif', 'max:6048'],
            'keterangan' => ['nullable', 'string']
        ];
    }

    public function attributes(): array
    {
        return [
            'tagihan_id' => 'Tagihan',
            'siswa_id' => 'Siswa',
            'metode_pembayaran' => 'Metode Pembayaran',
            'tanggal_bayar' => 'Tanggal Bayar',
            'jumlah_bayar' => 'Jumlah Bayar',
            'tujuan' => 'Tujuan Transfer',
            'bukti_pembayaran' => 'Bukti Pembayaran',
            'keterangan' => 'Keterangan'
        ];
    }
}
