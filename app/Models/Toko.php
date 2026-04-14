<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class Toko extends Model
{
    protected $table = 'tokos';

protected $fillable = [
    'user_id',
    'nama_toko',
    'deskripsi',
    'alamat_jalan',  // ← tambahkan ini
    'province_code',
    'city_code',
    'district_code',
    'village_code',
    'kode_pos',
    'latitude',
    'longitude',
];

    /**
     * Relasi ke user (penjual)
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    /**
     * Relasi ke provinsi
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function province()
    {
        return $this->belongsTo(Province::class, 'province_code', 'code');
    }

    /**
     * Relasi ke kota/kabupaten
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city()
    {
        return $this->belongsTo(City::class, 'city_code', 'code');
    }

    /**
     * Relasi ke kecamatan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function district()
    {
        return $this->belongsTo(District::class, 'district_code', 'code');
    }

    /**
     * Relasi ke desa/kelurahan
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function village()
    {
        return $this->belongsTo(Village::class, 'village_code', 'code');
    }

    /**
     * Relasi ke produk (produk yang dijual oleh toko ini)
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function produk()
    {
        return $this->hasMany(Produk::class, 'user_id', 'user_id');
    }

    /**
     * Accessor untuk mendapatkan alamat lengkap toko
     * Format: Desa, Kecamatan, Kota/Kabupaten, Provinsi, Kode Pos
     *
     * @return string
     */
    public function getAlamatLengkapAttribute()
    {
        $parts = [];

        if ($this->village) {
            $parts[] = $this->village->name;
        }
        if ($this->district) {
            $parts[] = $this->district->name;
        }
        if ($this->city) {
            $parts[] = $this->city->name;
        }
        if ($this->province) {
            $parts[] = $this->province->name;
        }
        if ($this->kode_pos) {
            $parts[] = $this->kode_pos;
        }

        return implode(', ', $parts);
    }

    /**
     * Accessor untuk mendapatkan alamat singkat (tanpa provinsi)
     * Format: Desa, Kecamatan, Kota/Kabupaten, Kode Pos
     *
     * @return string
     */
    public function getAlamatSingkatAttribute()
    {
        $parts = [];

        if ($this->village) {
            $parts[] = $this->village->name;
        }
        if ($this->district) {
            $parts[] = $this->district->name;
        }
        if ($this->city) {
            $parts[] = $this->city->name;
        }
        if ($this->kode_pos) {
            $parts[] = $this->kode_pos;
        }

        return implode(', ', $parts);
    }

    /**
     * Accessor untuk mendapatkan alamat dengan format lengkap untuk peta
     *
     * @return string
     */
    public function getAlamatMapAttribute()
    {
        $parts = [];

        if ($this->village) {
            $parts[] = $this->village->name;
        }
        if ($this->district) {
            $parts[] = $this->district->name;
        }
        if ($this->city) {
            $parts[] = $this->city->name;
        }
        if ($this->province) {
            $parts[] = $this->province->name;
        }
        if ($this->kode_pos) {
            $parts[] = $this->kode_pos;
        }

        // Tambahkan "Indonesia" untuk memastikan pencarian di Indonesia
        $parts[] = 'Indonesia';

        return implode(', ', $parts);
    }

    /**
     * Cek apakah toko sudah memiliki alamat lengkap
     *
     * @return bool
     */
    public function hasAlamatLengkap()
    {
        return !is_null($this->province_code)
            && !is_null($this->city_code)
            && !is_null($this->district_code)
            && !is_null($this->village_code);
    }

    /**
     * Scope untuk mencari toko berdasarkan user
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $userId
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMilikUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope untuk mencari toko yang memiliki produk
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMemilikiProduk($query)
    {
        return $query->has('produk');
    }

    /**
     * Scope untuk mencari toko berdasarkan kota
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $cityCode
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDiKota($query, $cityCode)
    {
        return $query->where('city_code', $cityCode);
    }

    /**
     * Hitung jumlah produk yang dimiliki toko
     *
     * @return int
     */
    public function getJumlahProdukAttribute()
    {
        return $this->produk()->count();
    }

    /**
     * Cek apakah toko dapat dihapus
     * Toko hanya bisa dihapus jika tidak memiliki produk
     *
     * @return bool
     */
    public function canDelete()
    {
        return $this->produk()->count() === 0;
    }

    /**
     * Boot method untuk menambahkan event
     */
    protected static function boot()
    {
        parent::boot();

        // Event sebelum toko dihapus
        static::deleting(function ($toko) {
            // Cek apakah toko memiliki produk
            if ($toko->produk()->count() > 0) {
                throw new \Exception('Tidak dapat menghapus toko karena masih memiliki produk');
            }
        });
    }
}
