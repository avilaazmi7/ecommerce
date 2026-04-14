<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'ID';

    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'role',
        'provinsi',
        'kota',
        'is_tersedia',
        // 'email_verified_at',
        // 'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_tersedia' => 'boolean',
        ];
    }

    /**
     * Relasi ke pesanan sebagai pembeli
     */
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'user_id');
    }

    /**
     * Relasi ke pesanan sebagai kurir
     */
    public function pesananSebagaiKurir()
    {
        return $this->hasMany(Pesanan::class, 'kurir_id');
    }

    /**
     * Relasi ke alamat user
     */
    public function alamat()
    {
        return $this->hasMany(UserAlamat::class, 'user_id');
    }

    /**
     * Scope untuk kurir yang tersedia
     */
    public function scopeTersedia($query)
    {
        return $query->where('role', 'kurir')
                     ->where('is_tersedia', true);
    }

    /**
     * Scope untuk kurir berdasarkan provinsi
     */
    public function scopeByProvinsi($query, $provinsi)
    {
        return $query->where('provinsi', $provinsi);
    }

    /**
     * Cek apakah kurir melayani provinsi tertentu
     */
    public function melayaniProvinsi($provinsi)
    {
        return $this->provinsi === $provinsi;
    }

    /**
     * Cek apakah user adalah kurir
     */
    public function isKurir()
    {
        return $this->role === 'kurir';
    }

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}