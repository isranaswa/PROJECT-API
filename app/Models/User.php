<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ✅ ini wajib untuk fitur token!

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // ✅ aktifkan trait Sanctum di sini

    /**
     * Kolom yang boleh diisi.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan dari hasil JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];
}
