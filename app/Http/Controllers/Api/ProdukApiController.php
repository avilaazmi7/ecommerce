<?php
// app/Http/Controllers/Api/ProdukApiController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\PesananDetail;
use App\Models\Ulasan; // Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukApiController extends Controller
{
    /**
     * Mendapatkan detail produk untuk modal
     */
    public function detail($id)
    {
        try {
            // Ambil data produk dengan relasi kategori
            $produk = Produk::with(['kategori'])->find($id);
            
            if (!$produk) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Hitung total terjual dari pesanan_detail
            $totalTerjual = PesananDetail::where('produk_id', $id)
                ->whereHas('pesanan', function($q) {
                    $q->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim']);
                })
                ->sum('qty');

            // Format foto URL
            $fotoUrl = null;
            if ($produk->foto) {
                // Cek apakah foto sudah berupa URL lengkap
                if (filter_var($produk->foto, FILTER_VALIDATE_URL)) {
                    $fotoUrl = $produk->foto;
                } else {
                    // Jika tidak, asumsikan file di storage
                    $fotoUrl = asset('storage/' . $produk->foto);
                }
            }

            // Ambil ulasan dari tabel ulasan
            $ulasan = Ulasan::where('produk_id', $id)
                ->with('user')
                ->latest()
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'bintang' => $item->bintang, // Gunakan 'bintang' sesuai model
                        'komentar' => $item->komentar ?? '',
                        'created_at' => $item->created_at,
                        'user' => $item->user ? [
                            'id' => $item->user->id,
                            'name' => $item->user->name
                        ] : null
                    ];
                });

            return response()->json([
                'success' => true,
                'id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'deskripsi' => $produk->deskripsi ?? 'Tidak ada deskripsi',
                'harga' => $produk->harga,
                'stok' => $produk->stok,
                'terjual' => $totalTerjual,
                'berat' => $produk->berat ?? 0,
                'ukuran' => $produk->ukuran,
                'warna' => $produk->warna,
                'foto' => $fotoUrl,
                'kategori' => $produk->kategori ? [
                    'id' => $produk->kategori->ID,
                    'nama_kategori' => $produk->kategori->nama_kategori
                ] : null,
                'ulasan' => $ulasan
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}