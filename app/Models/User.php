<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token'
    ];

    protected $dates = ['deleted_at'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed'
        ];
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function kepsek()
    {
        return $this->hasOne(Kepsek::class);
    }

    public function operator()
    {
        return $this->hasOne(Operator::class);
    }

    public function wali()
    {
        return $this->hasOne(Wali::class);
    }
}
