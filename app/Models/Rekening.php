<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rekening extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama_bank',
        'pemilik_akun',
        'rekening_akun',
        'foto'
    ];

    protected $dates = ['deleted_at'];
}
