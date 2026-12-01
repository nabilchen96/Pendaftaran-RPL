<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    public function canAdministerRpl(): bool
    {
        return in_array($this->role, ['Admin', 'Super Admin'], true);
    }

    public function isRplApplicant(): bool
    {
        return in_array($this->role, ['Pendaftar', 'Pemohon RPL'], true);
    }

    public function canUseSipencatar(): bool
    {
        return !in_array($this->role, ['Pemohon RPL', 'Asesor RPL', 'Komite RPL', 'Direktur', 'Super Admin'], true);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'role', 'jk', 'no_reg', 'foto'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function grupdetail()
    {
    	return $this->hasOne('App\Models\Detail_grup_penilaian');
    }
}
