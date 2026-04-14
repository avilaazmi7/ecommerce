<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Pembayaran;
use App\Models\UserAlamat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Helpers\OngkirHelper;
use App\Helpers\DiskonHelper;

class PembayaranController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:user']);
    }

    // =====================================================
    // TAMPILKAN HALAMAN PEMBAYARAN
    // =====================================================
    public function create($id)
    {
        try {
            $pesanan = Pesanan::with(['pembayaran', 'user', 'detail.produk', 'alamat.province'])
                ->where('user_id', auth()->id())
                ->findOrFail($id);

            if ($pesanan->pembayaran && $pesanan->pembayaran->status === 'paid') {
                return redirect()->route('pesanan.show', $pesanan->id)
                    ->with('info', 'Pembayaran untuk pesanan ini sudah selesai.');
            }

            if ($pesanan->status !== 'pending') {
                return redirect()->route('pesanan.show', $pesanan->id)
                    ->with('error', 'Pesanan tidak dapat dibayar karena status: ' . $pesanan->status);
            }

            // Ambil semua alamat user
            $daftarAlamat = UserAlamat::with(['province', 'city', 'district', 'village'])
                ->where('user_id', auth()->id())
                ->orderByDesc('alamat_utama')
                ->orderBy('ID')
                ->get();

            // Tentukan alamat terpilih
            $selectedAlamat = null;
            if ($pesanan->alamat_id) {
                $selectedAlamat = $daftarAlamat->firstWhere('ID', $pesanan->alamat_id);
            }
            if (!$selectedAlamat) {
                $selectedAlamat = $daftarAlamat->firstWhere('alamat_utama', true)
                    ?? $daftarAlamat->first();
            }

            // SELALU hitung ulang ongkir setiap kali halaman dibuka
            if ($selectedAlamat) {
                $pesanan = $this->hitungDanSimpanOngkir($pesanan, $selectedAlamat);
            }

            // Buat snap token baru
            $snapToken = $this->createSnapToken($pesanan);
            Pembayaran::updateOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'metode'            => 'midtrans',
                    'snap_token'        => $snapToken,
                    'midtrans_order_id' => $pesanan->kode_pesanan,
                    'status'            => 'pending',
                    'tanggal_bayar'     => null,
                ]
            );

            // Parse catatan untuk tampilan
            $catatan               = json_decode($pesanan->catatan, true) ?? [];
            $subtotalProduk        = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);
            $diskon                = $catatan['diskon'] ?? 0;
            $keteranganDiskon      = $catatan['keterangan_diskon'] ?? null;
            $subtotalSetelahDiskon = $catatan['subtotal_setelah_diskon'] ?? $subtotalProduk;
            $ongkir                = max(0, $pesanan->total_harga - $subtotalSetelahDiskon);

            $ongkirRincian = [];
            if (isset($catatan['ongkir'])) {
                $ongkirRincian = [
                    'ongkir'            => $catatan['ongkir'],
                    'kategori'          => $catatan['kategori'] ?? '',
                    'detail'            => $catatan['detail'] ?? null,
                    'menggunakan_jarak' => $catatan['menggunakan_jarak'] ?? false,
                    'jarak_km'          => $catatan['jarak_km'] ?? null,
                    'biaya_jarak'       => $catatan['biaya_jarak'] ?? null,
                    'biaya_berat'       => $catatan['biaya_berat'] ?? null,
                    'biaya_provinsi'    => $catatan['biaya_provinsi'] ?? null,
                    'kategori_provinsi' => $catatan['kategori_provinsi'] ?? null,
                    'berat_total'       => $catatan['berat_total'] ?? null,
                ];
            }

            return view('pembayaran.create', [
                'pesanan'               => $pesanan,
                'snapToken'             => $snapToken,
                'clientKey'             => config('services.midtrans.client_key'),
                'isProduction'          => config('services.midtrans.is_production'),
                'daftarAlamat'          => $daftarAlamat,
                'selectedAlamat'        => $selectedAlamat,
                'diskon'                => $diskon,
                'keteranganDiskon'      => $keteranganDiskon,
                'subtotalSetelahDiskon' => $subtotalSetelahDiskon,
                'ongkir'                => $ongkir,
                'ongkirRincian'         => $ongkirRincian,
            ]);

        } catch (\Exception $e) {
            Log::error('Error di pembayaran create: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('pesanan.index')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // =====================================================
    // SIMPAN ALAMAT + HITUNG ULANG ONGKIR (AJAX)
    // =====================================================
    public function saveAlamat(Request $request, $id)
    {
        try {
            $pesanan = Pesanan::with(['detail.produk'])
                ->where('user_id', auth()->id())
                ->findOrFail($id);

            if ($pesanan->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pesanan tidak dapat diubah karena statusnya ' . $pesanan->status,
                ], 400);
            }

            $alamat = UserAlamat::with(['province', 'city', 'district', 'village'])
                ->where('user_id', auth()->id())
                ->findOrFail($request->alamat_id);

            // Hitung ulang ongkir dengan alamat baru
            $pesanan = $this->hitungDanSimpanOngkir($pesanan, $alamat);

            // Ambil data dari catatan
            $catatan        = json_decode($pesanan->catatan, true) ?? [];
            $subtotalProduk = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);

            $diskon             = $catatan['diskon'] ?? 0;
            $keteranganDiskon   = $catatan['keterangan_diskon'] ?? null;
            $totalSetelahDiskon = $catatan['subtotal_setelah_diskon'] ?? $subtotalProduk;
            $ongkir             = $catatan['ongkir'] ?? 0;
            $beratTotal         = $catatan['berat_total'] ?? 0;
            $totalBayar         = $pesanan->total_harga;

            // Buat snap token baru
            $snapToken = $this->createSnapToken($pesanan);
            Pembayaran::updateOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'metode'            => 'midtrans',
                    'snap_token'        => $snapToken,
                    'midtrans_order_id' => $pesanan->kode_pesanan,
                    'status'            => 'pending',
                    'tanggal_bayar'     => null,
                ]
            );

            // ✅ Build HTML alamat langsung — TIDAK pakai view partial
            $html = $this->renderAlamatHtml($alamat);

            return response()->json([
                'success'                        => true,
                'html'                           => $html,
                'snap_token'                     => $snapToken,
                'ongkir'                         => $ongkir,
                'ongkir_formatted'               => OngkirHelper::formatOngkir($ongkir),
                'ongkir_detail'                  => $catatan['detail'] ?? null,
                'kategori_ongkir'                => $catatan['kategori'] ?? '',
                'kategori_provinsi'              => $catatan['kategori_provinsi'] ?? null,
                'menggunakan_jarak'              => $catatan['menggunakan_jarak'] ?? false,
                'jarak_km'                       => $catatan['jarak_km'] ?? null,
                'biaya_jarak'                    => $catatan['biaya_jarak'] ?? null,
                'biaya_berat'                    => $catatan['biaya_berat'] ?? null,
                'biaya_provinsi'                 => $catatan['biaya_provinsi'] ?? null,
                'diskon'                         => $diskon,
                'diskon_formatted'               => $diskon > 0 ? '- Rp ' . number_format($diskon, 0, ',', '.') : null,
                'diskon_keterangan'              => $keteranganDiskon,
                'subtotal_produk'                => $subtotalProduk,
                'subtotal_produk_formatted'      => 'Rp ' . number_format($subtotalProduk, 0, ',', '.'),
                'total_setelah_diskon'           => $totalSetelahDiskon,
                'total_setelah_diskon_formatted' => 'Rp ' . number_format($totalSetelahDiskon, 0, ',', '.'),
                'total_bayar'                    => $totalBayar,
                'total_formatted'                => 'Rp ' . number_format($totalBayar, 0, ',', '.'),
                'berat_total'                    => $beratTotal,
                'berat_formatted'                => number_format($beratTotal, 0, ',', '.') . ' gram',
                'message'                        => 'Alamat berhasil diperbarui',
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan'], 404);
        } catch (\Exception $e) {
            Log::error('saveAlamat error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    // =====================================================
    // CEK STATUS PEMBAYARAN (POLLING)
    // =====================================================
    public function checkStatus($id)
    {
        try {
            $pesanan = Pesanan::with('pembayaran')
                ->where('user_id', auth()->id())
                ->findOrFail($id);

            if (!$pesanan->pembayaran) {
                return response()->json(['status' => 'no_payment']);
            }

            $orderId      = $pesanan->pembayaran->midtrans_order_id ?? $pesanan->kode_pesanan;
            $serverKey    = config('services.midtrans.server_key');
            $isProduction = config('services.midtrans.is_production');
            $baseUrl      = $isProduction
                ? 'https://api.midtrans.com/v2'
                : 'https://api.sandbox.midtrans.com/v2';

            $response = Http::withBasicAuth($serverKey, '')
                ->get("{$baseUrl}/{$orderId}/status");

            if (!$response->successful()) {
                return response()->json([
                    'status'  => $pesanan->pembayaran->status,
                    'pesanan' => $pesanan->status,
                ]);
            }

            $data              = $response->json();
            $transactionStatus = $data['transaction_status'] ?? 'pending';
            $fraudStatus       = $data['fraud_status'] ?? null;

            $newDbStatus      = $pesanan->pembayaran->status;
            $newPesananStatus = $pesanan->status;

            if ($transactionStatus === 'capture' && $fraudStatus === 'accept') {
                $newDbStatus = 'paid'; $newPesananStatus = 'dibayar';
            } elseif ($transactionStatus === 'settlement') {
                $newDbStatus = 'paid'; $newPesananStatus = 'dibayar';
            } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
                $newDbStatus = 'failed'; $newPesananStatus = 'dibatalkan';
            } elseif ($transactionStatus === 'pending') {
                $newDbStatus = 'pending'; $newPesananStatus = 'pending';
            }

            DB::beginTransaction();
            try {
                if ($pesanan->pembayaran->status !== $newDbStatus) {
                    $pesanan->pembayaran->status = $newDbStatus;
                    $pesanan->pembayaran->metode = $data['payment_type'] ?? $pesanan->pembayaran->metode;
                    if ($newDbStatus === 'paid') $pesanan->pembayaran->tanggal_bayar = now();
                    $pesanan->pembayaran->save();
                }
                if ($pesanan->status !== $newPesananStatus) {
                    $pesanan->status = $newPesananStatus;
                    $pesanan->save();
                }
                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error update status: ' . $e->getMessage());
            }

            return response()->json([
                'transaction_status' => $transactionStatus,
                'status'             => $newDbStatus,
                'pesanan'            => $newPesananStatus,
                'redirect'           => in_array($newDbStatus, ['paid', 'failed']),
            ]);

        } catch (\Exception $e) {
            Log::error('Error checkStatus: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // =====================================================
    // FINISH CALLBACK
    // =====================================================
    public function finish(Request $request, $id)
    {
        $this->checkStatus($id);
        $pesanan = Pesanan::where('user_id', auth()->id())->findOrFail($id);

        if ($pesanan->status === 'dibayar') {
            return redirect()->route('pesanan.show', $pesanan->id)
                ->with('success', 'Pembayaran berhasil! Pesanan sedang diproses.');
        } elseif ($pesanan->status === 'dibatalkan') {
            return redirect()->route('pesanan.show', $pesanan->id)
                ->with('error', 'Pembayaran dibatalkan atau gagal.');
        }
        return redirect()->route('pesanan.show', $pesanan->id)
            ->with('info', 'Status pembayaran sedang diverifikasi...');
    }

    // =====================================================
    // PRIVATE: BUILD HTML ALAMAT (tanpa view partial)
    // =====================================================
    private function renderAlamatHtml(UserAlamat $alamat): string
    {
        $nama      = e($alamat->nama_penerima);
        $noHp      = e($alamat->no_hp);
        $alamatLgk = e($alamat->alamat_lengkap);
        $village   = e($alamat->village?->name ?? '');
        $district  = e($alamat->district?->name ?? '');
        $city      = e($alamat->city?->name ?? '');
        $province  = e($alamat->province?->name ?? '');
        $kodePos   = $alamat->kode_pos ? ' – ' . e($alamat->kode_pos) : '';
        $utama     = $alamat->alamat_utama
            ? '<span class="px-2 py-0.5 bg-orange-500 text-white text-xs rounded-full font-medium ml-1">Utama</span>'
            : '';

        return <<<HTML
<div class="bg-orange-50 rounded-xl p-4 border border-orange-200">
    <div class="flex items-start gap-3">
        <div class="w-9 h-9 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
            <i class="fas fa-home text-orange-500 text-sm"></i>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <p class="font-semibold text-gray-800 text-sm">{$nama}</p>
                <span class="text-gray-400 text-xs">{$noHp}</span>
                {$utama}
            </div>
            <p class="text-sm text-gray-600 mt-1">{$alamatLgk}</p>
            <p class="text-xs text-gray-400 mt-1">{$village}, {$district}, {$city}, {$province}{$kodePos}</p>
        </div>
    </div>
</div>
HTML;
    }

    // =====================================================
    // PRIVATE: HITUNG ONGKIR & SIMPAN KE PESANAN
    // =====================================================
    private function hitungDanSimpanOngkir(Pesanan $pesanan, UserAlamat $alamat): Pesanan
    {
        $subtotalProduk = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);

        // Diskon
        $diskonData         = DiskonHelper::hitungDiskonOtomatis($subtotalProduk);
        $diskon             = $diskonData['diskon'];
        $keteranganDiskon   = $diskonData['keterangan'];
        $totalSetelahDiskon = $subtotalProduk - $diskon;

        // Toko dari produk pertama
        $produkPertama = $pesanan->detail->first()?->produk;
        $toko = $produkPertama
            ? \App\Models\Toko::with('province')
                ->where('user_id', $produkPertama->user_id)
                ->first()
            : null;

        // Berat total
        $beratTotal = $pesanan->detail->sum(fn($d) => ($d->produk->berat ?? 0) * $d->qty);

        // Koordinat — cast ke float
        $tokoLat = $toko?->latitude  !== null ? (float) $toko->latitude  : null;
        $tokoLng = $toko?->longitude !== null ? (float) $toko->longitude : null;
        $userLat = $alamat->latitude  !== null ? (float) $alamat->latitude  : null;
        $userLng = $alamat->longitude !== null ? (float) $alamat->longitude : null;

        // Hitung ongkir
        $result = OngkirHelper::hitung(
            $tokoLat,
            $tokoLng,
            $userLat,
            $userLng,
            $toko?->province->name ?? '',
            optional($alamat->province)->name ?? '',
            $beratTotal
        );

        $totalBayar = $totalSetelahDiskon + $result['ongkir'];

        Log::info('hitungDanSimpanOngkir', [
            'toko_lat'  => $tokoLat, 'toko_lng' => $tokoLng,
            'user_lat'  => $userLat, 'user_lng' => $userLng,
            'jarak_km'  => $result['jarak_km'] ?? '-',
            'ongkir'    => $result['ongkir'],
            'detail'    => $result['detail'],
            'total_bayar' => $totalBayar,
        ]);

        // Simpan catatan JSON
        $pesanan->catatan = json_encode(array_merge(
            [
                'diskon'                  => $diskon,
                'keterangan_diskon'       => $keteranganDiskon,
                'subtotal_sebelum_diskon' => $subtotalProduk,
                'subtotal_setelah_diskon' => $totalSetelahDiskon,
                'berat_total'             => $beratTotal,
                'waktu'                   => now()->toDateTimeString(),
            ],
            $result
        ));

        $pesanan->alamat_id   = $alamat->ID;
        $pesanan->total_harga = $totalBayar;
        $pesanan->save();

        // Hapus snap token lama
        if ($pesanan->pembayaran) {
            $pesanan->pembayaran->snap_token = null;
            $pesanan->pembayaran->save();
        }

        return $pesanan;
    }

    // =====================================================
    // PRIVATE: BUAT SNAP TOKEN MIDTRANS
    // =====================================================
    private function createSnapToken(Pesanan $pesanan): string
    {
        $serverKey    = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production');
        $baseUrl      = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $subtotalProduk   = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);
        $catatan          = json_decode($pesanan->catatan ?? '{}', true) ?? [];
        $diskon           = $catatan['diskon'] ?? 0;
        $keteranganDiskon = $catatan['keterangan_diskon'] ?? null;

        $totalSetelahDiskon = $subtotalProduk - $diskon;
        $ongkir = max(0, (int) $pesanan->total_harga - $totalSetelahDiskon);

        // Item produk
        $items = $pesanan->detail->map(function ($d) {
            $nama   = mb_substr($d->nama_produk, 0, 50);
            $varian = array_filter([$d->warna ?? null, $d->ukuran ?? null]);
            if ($varian) {
                $varianStr = ' - ' . implode(' ', $varian);
                $nama      = mb_substr($nama, 0, 50 - mb_strlen($varianStr)) . $varianStr;
            }
            return [
                'id'       => (string) $d->produk_id,
                'price'    => (int) $d->harga,
                'quantity' => (int) $d->qty,
                'name'     => $nama,
            ];
        })->toArray();

        if ($diskon > 0) {
            $items[] = [
                'id'       => 'DISKON',
                'price'    => (int) -$diskon,
                'quantity' => 1,
                'name'     => mb_substr($keteranganDiskon ?? 'Diskon', 0, 50),
            ];
        }

        if ($ongkir > 0) {
            $items[] = [
                'id'       => 'ONGKIR',
                'price'    => (int) $ongkir,
                'quantity' => 1,
                'name'     => 'Ongkos Kirim',
            ];
        }

        // Alamat pengiriman
        $shippingAddress = [];
        if ($pesanan->alamat_id) {
            $alamat = UserAlamat::with(['city', 'province'])->find($pesanan->alamat_id);
            if ($alamat) {
                $shippingAddress = [
                    'shipping_address' => [
                        'first_name'   => $alamat->nama_penerima,
                        'phone'        => $alamat->no_hp,
                        'address'      => $alamat->alamat_lengkap,
                        'city'         => $alamat->city?->name ?? '',
                        'postal_code'  => $alamat->kode_pos ?? '',
                        'country_code' => 'IDN',
                    ],
                ];
            }
        }

        $payload = array_merge([
            'transaction_details' => [
                'order_id'     => $pesanan->kode_pesanan,
                'gross_amount' => (int) $pesanan->total_harga,
            ],
            'customer_details' => [
                'first_name' => $pesanan->user->name,
                'email'      => $pesanan->user->email,
            ],
            'item_details' => $items,
            'callbacks'    => [
                'finish' => route('pembayaran.finish', $pesanan->id),
            ],
        ], $shippingAddress);

        Log::info('Midtrans Payload', ['payload' => $payload]);

        $response = Http::withBasicAuth($serverKey, '')->post($baseUrl, $payload);

        if (!$response->successful()) {
            Log::error('Midtrans error: ' . $response->body());
            throw new \Exception(
                'Gagal membuat transaksi Midtrans: '
                . ($response->json()['error_messages'][0] ?? $response->body())
            );
        }

        return $response->json()['token'];
    }
}