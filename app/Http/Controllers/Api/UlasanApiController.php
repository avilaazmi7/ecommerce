<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use App\Models\Produk;
use Illuminate\Http\Request;

class UlasanApiController extends Controller
{
    /**
     * Get ulasan by produk ID
     */
    public function getByProduk($produkId)
    {
        try {
            // Cek apakah produk ada
            $produk = Produk::find($produkId);
            if (!$produk) {
                return response()->json([
                    'success' => false,
                    'error' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Ambil ulasan dengan relasi user
            $ulasan = Ulasan::with('user')
                ->where('produk_id', $produkId)
                ->orderBy('created_at', 'desc')
                ->get();
            
            $rataRating = $ulasan->avg('bintang');
            
            return response()->json([
                'success' => true,
                'produk' => [
                    'id' => $produk->id,
                    'nama' => $produk->nama_produk
                ],
                'ulasan' => $ulasan->map(function($u) {
                    return [
                        'id' => $u->id,
                        'bintang' => $u->bintang,
                        'komentar' => $u->komentar,
                        'created_at' => $u->created_at->format('Y-m-d H:i:s'),
                        'user' => $u->user ? [
                            'name' => $u->user->name,
                            'inisial' => substr($u->user->name, 0, 1)
                        ] : [
                            'name' => 'Anonymous',
                            'inisial' => 'A'
                        ]
                    ];
                }),
                'rata_rating' => round($rataRating, 1),
                'total' => $ulasan->count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal memuat ulasan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get ringkasan ulasan untuk semua produk (opsional)
     */
    public function getRingkasan($produkId)
    {
        try {
            $ulasan = Ulasan::where('produk_id', $produkId);
            
            $total = $ulasan->count();
            $rataRating = $ulasan->avg('bintang');
            
            // Hitung distribusi bintang
            $distribusi = [
                5 => $ulasan->where('bintang', 5)->count(),
                4 => $ulasan->where('bintang', 4)->count(),
                3 => $ulasan->where('bintang', 3)->count(),
                2 => $ulasan->where('bintang', 2)->count(),
                1 => $ulasan->where('bintang', 1)->count(),
            ];
            
            return response()->json([
                'success' => true,
                'total' => $total,
                'rata_rating' => round($rataRating, 1),
                'distribusi' => $distribusi
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal memuat ringkasan ulasan'
            ], 500);
        }
    }
}