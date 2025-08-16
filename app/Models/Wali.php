<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Wali extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nik',
        'nama',
        'no_hp',
        'jenis_kelamin',
        'agama',
        'alamat',
        'pekerjaan',
        'hubungan',
        'foto',
        'status'
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'nik' => 'string'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function getNama()
    {
        $nama = explode(' ', $this->nama)[0];
        return $nama;
    }

    public function getFoto()
    {
        if ($this->foto == "") {
            return 'assets/img/avatars/avatar.png';
        }

        return 'storage/' . $this->foto;
    }

    public function getNoHP()
    {
        if (preg_match('/^\+62/', $this->no_hp)) {
            return $this->no_hp;
        }

        if (preg_match('/^0(\d+)/', $this->no_hp, $matches)) {
            return '+62' . $matches[1];
        }

        return '+62' . $this->no_hp;
    }
}
