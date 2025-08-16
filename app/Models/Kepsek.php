<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kepsek extends Model
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'no_hp',
        'email',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'agama',
        'jabatan',
        'alamat',
        'foto',
        'status'
    ];

    protected $dates = ['deleted_at'];

    protected $casts = [
        'nip' => 'string'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNama()
    {
        $nama = explode(' ', $this->nama)[0];
        return $nama;
    }

    public function getNamaTanpaGelar()
    {
        return trim(explode(',', $this->nama)[0]);
    }

    public function getFoto()
    {
        if ($this->foto == "") {
            return 'assets/img/avatars/avatar.png';
        }

        return 'storage/' . $this->foto;
    }

    public function getNoHp()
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
