<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class UserAlamat extends Model
{
    protected $table = 'user_alamat';

    protected $fillable = [
        'user_id',
        'province_code',
        'city_code',
        'district_code',
        'village_code',
        'nama_penerima',
        'no_hp',
        'alamat_lengkap',
        'kode_pos',
        'latitude',
        'longitude',
        'alamat_utama'
    ];

    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'code');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'district_code', 'code');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_code', 'code');
    }
}
