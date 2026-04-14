<?php
// app/Models/Pesanan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'kurir_id',
        'alamat_id',
        'kode_pesanan',
        'total_harga',
        'status',
        'catatan',
        'no_resi',
        'tanggal_pembayaran',
        'tanggal_pengiriman',
        'tanggal_selesai',
        'invoice_sent_at',
    ];

    protected $casts = [
        'status' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'tanggal_pembayaran' => 'datetime',
        'tanggal_pengiriman' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'invoice_sent_at' => 'datetime',
    ];

    /**
     * Mendapatkan provinsi pengiriman dari alamat
     */
    public function getProvinsiPengirimanAttribute()
    {
        if (!$this->alamat) {
            return null;
        }
        
        // Ambil nama provinsi dari relasi province
        return $this->alamat->province ? $this->alamat->province->name : null;
    }

    /**
     * Mendapatkan kota pengiriman dari alamat
     */
    public function getKotaPengirimanAttribute()
    {
        if (!$this->alamat) {
            return null;
        }
        
        // Ambil nama kota dari relasi city
        return $this->alamat->city ? $this->alamat->city->name : null;
    }

    /**
     * Mendapatkan alamat lengkap pengiriman
     */
    public function getAlamatLengkapAttribute()
    {
        if (!$this->alamat) {
            return null;
        }
        
        $alamat = $this->alamat->alamat_lengkap;
        $provinsi = $this->provinsi_pengiriman;
        $kota = $this->kota_pengiriman;
        $kodePos = $this->alamat->kode_pos;
        
        return "{$alamat}, {$kota}, {$provinsi} {$kodePos}";
    }

    // ... (method lainnya tetap sama)
    
    public function getInfoDiskonAttribute()
    {
        // ... tetap sama
    }

    public function detail()
    {
        return $this->hasMany(PesananDetail::class, 'pesanan_id');
    }

    public function alamat()
    {
        return $this->belongsTo(UserAlamat::class, 'alamat_id', 'ID');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'ID');
    }

    public function kurir()
    {
        return $this->belongsTo(User::class, 'kurir_id', 'ID');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'pesanan_id');
    }

    public function kurirAssignment()
    {
        return $this->hasOne(KurirAssignment::class, 'pesanan_id');
    }

    public static function generateKodePesanan()
    {
        $prefix = 'INV';
        $date = now()->format('ymd');
        $random = strtoupper(substr(uniqid(), -4));

        return $prefix . $date . $random;
    }

    public function hasProductFromSeller($sellerId)
    {
        return $this->detail->contains(function ($detail) use ($sellerId) {
            return $detail->produk && $detail->produk->user_id == $sellerId;
        });
    }

    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'yellow',
            'dibayar' => 'blue',
            'diproses' => 'orange',
            'dikirim' => 'purple',
            'selesai' => 'green',
            'dibatalkan' => 'red',
            default => 'gray'
        };
    }

    public function getStatusIconAttribute()
    {
        return match ($this->status) {
            'pending' => 'fa-clock',
            'dibayar' => 'fa-credit-card',
            'diproses' => 'fa-box-open',
            'dikirim' => 'fa-truck',
            'selesai' => 'fa-check-circle',
            'dibatalkan' => 'fa-times-circle',
            default => 'fa-circle'
        };
    }
}