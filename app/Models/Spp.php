<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Spp extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'angkatan',
        'periode',
        'nominal',
        'keterangan'
    ];

    protected $dates = ['deleted_at'];

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class);
    }
}
