<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Toko;
use App\Models\UserAlamat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Laravolt\Indonesia\Models\Province;
use Laravolt\Indonesia\Models\City;
use Laravolt\Indonesia\Models\District;
use Laravolt\Indonesia\Models\Village;

class TrackingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mendapatkan alamat lengkap toko berdasarkan pesanan
     */
    public function getTokoAlamat($pesananId)
    {
        try {
            $pesanan = Pesanan::with('detail.produk')->findOrFail($pesananId);
            
            // Ambil produk pertama untuk mendapatkan penjual
            $detailPertama = $pesanan->detail->first();
            if (!$detailPertama || !$detailPertama->produk) {
                return response()->json([
                    'success' => false,
                    'error' => 'Produk tidak ditemukan'
                ], 404);
            }

            // Cari toko berdasarkan user_id penjual
            $toko = Toko::where('user_id', $detailPertama->produk->user_id)->first();
            
            if (!$toko) {
                return response()->json([
                    'success' => false,
                    'error' => 'Toko tidak ditemukan'
                ], 404);
            }

            // Dapatkan nama wilayah
            $province = Province::where('code', $toko->province_code)->first();
            $city = City::where('code', $toko->city_code)->first();
            $district = District::where('code', $toko->district_code)->first();
            $village = Village::where('code', $toko->village_code)->first();

            $alamatLengkap = trim(
                ($village ? $village->name . ', ' : '') .
                ($district ? $district->name . ', ' : '') .
                ($city ? $city->name . ', ' : '') .
                ($province ? $province->name : '') .
                ($toko->kode_pos ? ' ' . $toko->kode_pos : '')
            );

            return response()->json([
                'success' => true,
                'nama_toko' => $toko->nama_toko,
                'alamat' => $alamatLengkap,
                'province' => $province->name ?? '-',
                'city' => $city->name ?? '-',
                'district' => $district->name ?? '-',
                'village' => $village->name ?? '-',
                'kode_pos' => $toko->kode_pos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mendapatkan alamat toko: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan alamat tujuan (pembeli)
     */
    public function getTujuanAlamat($pesananId)
    {
        try {
            $pesanan = Pesanan::with('alamat')->findOrFail($pesananId);
            
            if (!$pesanan->alamat) {
                return response()->json([
                    'success' => false,
                    'error' => 'Alamat tujuan tidak ditemukan'
                ], 404);
            }

            $alamat = $pesanan->alamat;
            
            // Dapatkan nama wilayah
            $province = Province::where('code', $alamat->province_code)->first();
            $city = City::where('code', $alamat->city_code)->first();
            $district = District::where('code', $alamat->district_code)->first();
            $village = Village::where('code', $alamat->village_code)->first();

            $alamatLengkap = trim(
                ($alamat->alamat_lengkap ? $alamat->alamat_lengkap . ', ' : '') .
                ($village ? $village->name . ', ' : '') .
                ($district ? $district->name . ', ' : '') .
                ($city ? $city->name . ', ' : '') .
                ($province ? $province->name : '') .
                ($alamat->kode_pos ? ' ' . $alamat->kode_pos : '')
            );

            return response()->json([
                'success' => true,
                'nama_penerima' => $alamat->nama_penerima,
                'no_hp' => $alamat->no_hp,
                'alamat' => $alamatLengkap,
                'province' => $province->name ?? '-',
                'city' => $city->name ?? '-',
                'district' => $district->name ?? '-',
                'village' => $village->name ?? '-',
                'kode_pos' => $alamat->kode_pos
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mendapatkan alamat tujuan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Geocoding - mengubah alamat menjadi koordinat
     */
    public function geocode(Request $request)
    {
        $request->validate([
            'address' => 'required|string'
        ]);

        try {
            // Tambahkan delay untuk menghindari rate limiting
            usleep(500000); // 0.5 detik
            
            $response = Http::withHeaders([
                'User-Agent' => 'RajaFutsal/1.0',
                'Accept-Language' => 'id'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $request->address,
                'format' => 'json',
                'limit' => 1,
                'countrycodes' => 'id' // Batasi ke Indonesia
            ]);

            if ($response->successful() && count($response->json()) > 0) {
                $data = $response->json()[0];
                return response()->json([
                    'success' => true,
                    'lat' => (float) $data['lat'],
                    'lng' => (float) $data['lon'],
                    'display_name' => $data['display_name']
                ]);
            }

            // Jika tidak ditemukan, coba dengan format alamat yang lebih sederhana
            $simpleAddress = explode(',', $request->address)[0]; // Ambil bagian pertama alamat
            $response2 = Http::withHeaders([
                'User-Agent' => 'RajaFutsal/1.0'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $simpleAddress,
                'format' => 'json',
                'limit' => 1,
                'countrycodes' => 'id'
            ]);

            if ($response2->successful() && count($response2->json()) > 0) {
                $data = $response2->json()[0];
                return response()->json([
                    'success' => true,
                    'lat' => (float) $data['lat'],
                    'lng' => (float) $data['lon'],
                    'display_name' => $data['display_name'],
                    'note' => 'Menggunakan alamat sederhana'
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Alamat tidak ditemukan di peta'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mendapatkan koordinat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan lokasi kurir secara real-time
     */
    public function getKurirLocation($pesananId)
    {
        try {
            $pesanan = Pesanan::with('kurirAssignment', 'alamat', 'kurir')->findOrFail($pesananId);
            
            // Hitung progress berdasarkan status
            $progress = 0;
            $status = 'ditugaskan';
            $message = 'Kurir belum mengambil paket';
            
            if ($pesanan->kurirAssignment) {
                $status = $pesanan->kurirAssignment->status;
                
                switch ($status) {
                    case 'ditugaskan':
                        $progress = 0;
                        $message = 'Kurir sedang menuju toko';
                        break;
                    case 'dijemput':
                        $progress = 30;
                        $message = 'Paket sudah diambil, dalam perjalanan';
                        break;
                    case 'diantar':
                        $progress = 70;
                        $message = 'Kurir sedang mengantar pesanan';
                        break;
                    case 'selesai':
                        $progress = 100;
                        $message = 'Pesanan sudah sampai tujuan';
                        break;
                }
            }

            // Untuk demo, kita akan menggunakan koordinat default jika tidak ada
            $kurirLat = null;
            $kurirLng = null;
            
            // Gunakan koordinat Depok sebagai default jika tidak ada
            if ($status == 'dijemput') {
                $kurirLat = -6.3948;
                $kurirLng = 106.8226;
            } else if ($status == 'diantar') {
                $kurirLat = -6.4025;
                $kurirLng = 106.7942;
            }

            return response()->json([
                'success' => true,
                'progress' => $progress,
                'status' => $status,
                'message' => $message,
                'kurir' => [
                    'nama' => $pesanan->kurir->name ?? 'Kurir',
                    'no_hp' => $pesanan->kurir->no_hp ?? '-',
                    'latitude' => $kurirLat,
                    'longitude' => $kurirLng
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Gagal mendapatkan lokasi kurir: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mendapatkan rute antara toko dan tujuan
     */
    public function getRoute($pesananId)
    {
        try {
            // Untuk demo, gunakan koordinat default
            return response()->json([
                'success' => true,
                'start' => [
                    'lat' => -6.3948,
                    'lng' => 106.8226
                ],
                'end' => [
                    'lat' => -6.4025,
                    'lng' => 106.7942
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Tidak dapat menentukan rute'
            ], 500);
        }
    }

    /**
     * Batch geocoding untuk beberapa alamat
     */
    public function batchGeocode(Request $request)
    {
        $request->validate([
            'addresses' => 'required|array',
            'addresses.*' => 'required|string'
        ]);

        $results = [];
        
        foreach ($request->addresses as $key => $address) {
            try {
                usleep(500000); // 0.5 detik delay
                
                $response = Http::withHeaders([
                    'User-Agent' => 'RajaFutsal/1.0'
                ])->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $address,
                    'format' => 'json',
                    'limit' => 1,
                    'countrycodes' => 'id'
                ]);

                if ($response->successful() && count($response->json()) > 0) {
                    $data = $response->json()[0];
                    $results[$key] = [
                        'success' => true,
                        'lat' => (float) $data['lat'],
                        'lng' => (float) $data['lon'],
                        'display_name' => $data['display_name']
                    ];
                } else {
                    $results[$key] = [
                        'success' => false,
                        'error' => 'Alamat tidak ditemukan'
                    ];
                }
            } catch (\Exception $e) {
                $results[$key] = [
                    'success' => false,
                    'error' => 'Gagal mendapatkan koordinat'
                ];
            }
        }

        return response()->json($results);
    }
}