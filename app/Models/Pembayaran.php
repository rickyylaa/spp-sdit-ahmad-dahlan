<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pembayaran extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'tagihan_id',
        'siswa_id',
        'wali_id',
        'operator_id',
        'kode_pembayaran',
        'metode_pembayaran',
        'tanggal_bayar',
        'jumlah_bayar',
        'bukti_pembayaran',
        'keterangan',
        'status'
    ];

    protected $dates = ['deleted_at'];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function wali()
    {
        return $this->belongsTo(Wali::class);
    }

    public function operator()
    {
        return $this->belongsTo(Operator::class);
    }
}
