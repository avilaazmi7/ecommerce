<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\Province;

class KurirProvinsi extends Model
{
    protected $table = 'kurir_provinsi';

    protected $fillable = [
        'kurir_id',
        'province_code',
    ];

    /**
     * Relasi ke user (kurir)
     */
    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id', 'ID');
    }

    /**
     * Relasi ke provinsi
     */
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }
}