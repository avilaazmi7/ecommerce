<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Pesanan;
use App\Models\PesananDetail;
use App\Models\Chat;
use App\Models\ChatMessage;
use App\Models\Keranjang;
use App\Models\Toko;
use App\Models\Pembayaran;
use App\Models\KurirAssignment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $userId = $user->getAttribute('ID');

        if ($user->role == 'kurir') {
            return redirect()->route('kurir.dashboard');
        }

        $totalUsers = null;
        $totalKategori = null;
        $totalProduk = null;
        $statistikPesanan = [];
        $produkTerlaris = [];
        $aktivitasTerbaru = [];
        $pendapatanBulanIni = 0;
        $pendapatanBulanLalu = 0;
        $toko = null;
        $statistikToko = [];
        $metodePembayaran = [];
        $statistikKurir = [];
        $chartData = [
            'bulan' => [],
            'jumlah' => []
        ];
        $pendapatanHarianBulanIni = [];
        $pendapatanHarianBulanLalu = [];

        if ($user->role == 'penjual') {
            $totalUsers     = User::count();
            $totalKategori  = Kategori::count();
            $totalProduk    = Produk::where('user_id', $userId)->count();
            $statistikPesanan   = $this->getStatistikPesanan($userId);
            $produkTerlaris     = $this->getProdukTerlaris($userId);
            $aktivitasTerbaru   = $this->getAktivitasTerbaru($userId);
            $pendapatanBulanIni  = $this->getPendapatanBulanIni($userId);
            $pendapatanBulanLalu = $this->getPendapatanBulanLalu($userId);
            $toko               = Toko::where('user_id', $userId)->first();
            $statistikToko      = $this->getStatistikToko($userId);
            $metodePembayaran   = $this->getStatistikPembayaran($userId);
            $statistikKurir     = $this->getStatistikKurir($userId);
            
            // AMBIL DATA HARIAN UNTUK CHART
            $pendapatanHarianBulanIni = $this->getPendapatanHarian($userId, Carbon::now()->month, Carbon::now()->year);
            $pendapatanHarianBulanLalu = $this->getPendapatanHarian($userId, Carbon::now()->subMonth()->month, Carbon::now()->subMonth()->year);

            if (!empty($statistikPesanan)) {
                $chartData = [
                    'bulan'  => $statistikPesanan['bulan'],
                    'jumlah' => $statistikPesanan['jumlah']
                ];
            }
        }

        $produks = Produk::where('user_id', $userId)
            ->with('kategori')->latest()->take(6)->get();

        return view('dashboard', compact(
            'totalUsers','totalKategori','totalProduk','produks',
            'statistikPesanan','produkTerlaris','aktivitasTerbaru',
            'pendapatanBulanIni','pendapatanBulanLalu',
            'toko','statistikToko','metodePembayaran','statistikKurir','chartData',
            'pendapatanHarianBulanIni', 'pendapatanHarianBulanLalu'
        ));
    }
    
    /**
     * Mendapatkan statistik pesanan per hari dalam bulan ini
     */
    private function getStatistikPesanan($userId)
    {
        $tanggal = collect();
        $jumlah = collect();
        
        // Ambil jumlah hari dalam bulan ini
        $now = Carbon::now();
        $daysInMonth = $now->daysInMonth;
        
        // Loop dari tanggal 1 sampai akhir bulan
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $tanggalBulanIni = Carbon::createFromDate($now->year, $now->month, $i);
            
            // Format tanggal: 1 Jan, 2 Jan, dst
            $tanggal->push($tanggalBulanIni->translatedFormat('j M'));
            
            // Hitung jumlah pesanan pada tanggal tersebut
            $count = Pesanan::whereHas('detail', function ($q) use ($userId) {
                    $q->whereHas('produk', function ($q2) use ($userId) {
                        $q2->where('user_id', $userId);
                    });
                })
                ->whereDate('created_at', $tanggalBulanIni->toDateString())
                ->count();
            
            $jumlah->push($count);
        }
        
        return ['bulan' => $tanggal, 'jumlah' => $jumlah];
    }
    
    /**
     * Mendapatkan produk terlaris - DIPERBAIKI
     */
    private function getProdukTerlaris($userId)
    {
        // Menggunakan PesananDetail langsung tanpa relasi yang mungkin belum ada
        $produkIds = PesananDetail::whereHas('pesanan', function($q) {
                $q->where('status', 'selesai');
            })
            ->whereHas('produk', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->select('produk_id', DB::raw('SUM(qty) as total_terjual'))
            ->groupBy('produk_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->pluck('produk_id')
            ->toArray();
        
        if (empty($produkIds)) {
            return collect([]);
        }
        
        return Produk::whereIn('id', $produkIds)
            ->with('kategori')
            ->get()
            ->map(function($produk) use ($produkIds) {
                // Hitung total terjual
                $totalTerjual = PesananDetail::where('produk_id', $produk->id)
                    ->whereHas('pesanan', function($q) {
                        $q->where('status', 'selesai');
                    })
                    ->sum('qty');
                
                $produk->total_terjual = $totalTerjual;
                return $produk;
            })
            ->sortByDesc('total_terjual')
            ->values();
    }
    
    /**
     * Mendapatkan aktivitas terbaru
     */
    private function getAktivitasTerbaru($userId)
    {
        $aktivitas = collect();
        
        // Pesanan terbaru
        $pesananTerbaru = Pesanan::whereHas('detail', function($q) use ($userId) {
                $q->whereHas('produk', function($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })
            ->with('user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'pesanan',
                    'message' => "Pesanan baru dari {$item->user->name}",
                    'waktu' => $item->created_at,
                    'status' => $item->status
                ];
            });
        
        // Chat terbaru
        $chatTerbaru = Chat::where('penjual_id', $userId)
            ->with('user')
            ->latest()
            ->take(3)
            ->get()
            ->map(function($item) {
                $pesanTerakhir = $item->messages()->latest()->first();
                return [
                    'type' => 'chat',
                    'message' => "Chat dengan {$item->user->name}" . ($pesanTerakhir ? ": {$pesanTerakhir->message}" : ''),
                    'waktu' => $pesanTerakhir ? $pesanTerakhir->created_at : $item->created_at
                ];
            });
        
        // Produk habis
        $produkHabis = Produk::where('user_id', $userId)
            ->where('stok', 0)
            ->take(3)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'warning',
                    'message' => "Produk {$item->nama_produk} habis!",
                    'waktu' => $item->updated_at
                ];
            });
        
        return $pesananTerbaru->concat($chatTerbaru)->concat($produkHabis)
            ->sortByDesc('waktu')
            ->take(5)
            ->values();
    }
    
    /**
     * Mendapatkan pendapatan bulan ini
     */
    private function getPendapatanBulanIni($userId)
    {
        return Pesanan::whereHas('detail', function ($q) use ($userId) {
                $q->whereHas('produk', function ($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })
            ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_harga');
    }

    /**
     * Mendapatkan pendapatan bulan lalu
     */
    private function getPendapatanBulanLalu($userId)
    {
        return Pesanan::whereHas('detail', function ($q) use ($userId) {
                $q->whereHas('produk', function ($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })
            ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('total_harga');
    }
    
    /**
     * Mendapatkan data pendapatan per hari untuk chart perbandingan
     */
    private function getPendapatanHarian($userId, $bulan, $tahun)
    {
        $data = [];
        $daysInMonth = Carbon::createFromDate($tahun, $bulan, 1)->daysInMonth;
        
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $tanggal = Carbon::createFromDate($tahun, $bulan, $i);
            
            $pendapatan = Pesanan::whereHas('detail', function ($q) use ($userId) {
                    $q->whereHas('produk', function ($q2) use ($userId) {
                        $q2->where('user_id', $userId);
                    });
                })
                ->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])
                ->whereDate('created_at', $tanggal->toDateString())
                ->sum('total_harga');
            
            $data[] = [
                'tanggal' => $tanggal->format('j M'),
                'hari' => $i,
                'pendapatan' => $pendapatan,
                'hari_nama' => $tanggal->translatedFormat('D')
            ];
        }
        
        return $data;
    }
    
    /**
     * Mendapatkan statistik toko
     */
    private function getStatistikToko($userId)
    {
        $toko = Toko::where('user_id', $userId)->first();
        
        if (!$toko) {
            return [
                'sudah_dibuat' => false,
                'alamat_lengkap' => null,
                'kota' => null,
                'provinsi' => null,
                'kode_pos' => null,
                'jumlah_produk' => Produk::where('user_id', $userId)->count()
            ];
        }
        
        return [
            'sudah_dibuat' => true,
            'nama_toko' => $toko->nama_toko,
            'alamat_lengkap' => $toko->alamat_lengkap,
            'alamat_singkat' => $toko->alamat_singkat,
            'kota' => $toko->city ? $toko->city->name : '-',
            'provinsi' => $toko->province ? $toko->province->name : '-',
            'kode_pos' => $toko->kode_pos ?? '-',
            'desa' => $toko->village ? $toko->village->name : '-',
            'kecamatan' => $toko->district ? $toko->district->name : '-',
            'latitude' => $toko->latitude,
            'longitude' => $toko->longitude,
            'jumlah_produk' => $toko->produk()->count(),
            'alamat_lengkap_map' => $toko->alamat_map
        ];
    }
    
    /**
     * Mendapatkan statistik metode pembayaran
     */
    private function getStatistikPembayaran($userId)
    {
        // Ambil semua pesanan yang terkait dengan produk penjual
        $pesananIds = Pesanan::whereHas('detail', function($q) use ($userId) {
                $q->whereHas('produk', function($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })
            ->pluck('id')
            ->toArray();
        
        // Jika tidak ada pesanan, return data kosong
        if (empty($pesananIds)) {
            return [
                'metode' => [],
                'status' => [
                    'pending' => 0,
                    'settlement' => 0,
                    'success' => 0,
                    'failed' => 0,
                    'expire' => 0
                ],
                'total_transaksi' => 0,
                'total_nominal' => 0
            ];
        }
        
        // Statistik pembayaran berdasarkan metode
        $metodeStats = Pembayaran::whereIn('pesanan_id', $pesananIds)
            ->select('metode', DB::raw('count(*) as total'), DB::raw('SUM(pesanan.total_harga) as nominal'))
            ->join('pesanan', 'pembayarans.pesanan_id', '=', 'pesanan.id')
            ->groupBy('metode')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->metode => [
                    'total' => $item->total,
                    'nominal' => $item->nominal ?? 0
                ]];
            })
            ->toArray();
        
        // Statistik status pembayaran
        $statusStats = Pembayaran::whereIn('pesanan_id', $pesananIds)
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function($item) {
                return [$item->status => $item->total];
            })
            ->toArray();
        
        // Daftar metode pembayaran yang tersedia
        $semuaMetode = [
            'bank_transfer' => 'Bank Transfer',
            'credit_card' => 'Kartu Kredit',
            'e_wallet' => 'E-Wallet',
            'cod' => 'COD (Bayar di Tempat)',
            'indomaret' => 'Indomaret',
            'alfamart' => 'Alfamart'
        ];
        
        $metodeList = [];
        foreach ($semuaMetode as $key => $label) {
            $metodeList[$key] = [
                'label' => $label,
                'total' => $metodeStats[$key]['total'] ?? 0,
                'nominal' => $metodeStats[$key]['nominal'] ?? 0
            ];
        }
        
        // Hitung total nominal dengan aman
        $totalNominal = 0;
        foreach ($metodeStats as $stat) {
            $totalNominal += $stat['nominal'] ?? 0;
        }
        
        return [
            'metode' => $metodeList,
            'status' => [
                'pending' => $statusStats['pending'] ?? 0,
                'settlement' => $statusStats['settlement'] ?? 0,
                'success' => $statusStats['success'] ?? 0,
                'failed' => $statusStats['failed'] ?? 0,
                'expire' => $statusStats['expire'] ?? 0
            ],
            'total_transaksi' => array_sum($statusStats),
            'total_nominal' => $totalNominal
        ];
    }

    /**
     * Mendapatkan statistik kurir - DIPERBAIKI
     */
    private function getStatistikKurir($userId)
    {
        // Ambil semua pesanan yang terkait dengan produk penjual
        $pesananIds = Pesanan::whereHas('detail', function($q) use ($userId) {
                $q->whereHas('produk', function($q2) use ($userId) {
                    $q2->where('user_id', $userId);
                });
            })
            ->pluck('id')
            ->toArray();
        
        // Inisialisasi default
        $assignmentStats = [
            'ditugaskan' => 0,
            'dijemput' => 0,
            'diantar' => 0,
            'selesai' => 0
        ];
        
        $kurirTerlibat = collect([]);
        $kurirTersedia = 0;
        $totalKurir = 0;
        $avgWaktuPengiriman = 0;
        
        // Jika ada pesanan, baru jalankan query
        if (!empty($pesananIds)) {
            // Statistik kurir assignment
            $assignmentResults = KurirAssignment::whereIn('pesanan_id', $pesananIds)
                ->select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->mapWithKeys(function($item) {
                    return [$item->status => $item->total];
                })
                ->toArray();
            
            // Merge dengan default
            $assignmentStats = array_merge($assignmentStats, $assignmentResults);
            
            // Kurir yang pernah bertugas
            $kurirTerlibat = KurirAssignment::whereIn('pesanan_id', $pesananIds)
                ->with('kurir')
                ->select('kurir_id', DB::raw('count(*) as total_tugas'))
                ->groupBy('kurir_id')
                ->orderByDesc('total_tugas')
                ->take(5)
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->kurir_id,
                        'nama' => $item->kurir->name ?? 'Unknown',
                        'total_tugas' => $item->total_tugas
                    ];
                });
            
            // Rata-rata waktu pengiriman (dalam jam)
            $assignments = KurirAssignment::whereIn('pesanan_id', $pesananIds)
                ->where('status', 'selesai')
                ->whereNotNull('tanggal_diterima')
                ->get();
            
            if ($assignments->count() > 0) {
                $totalJam = 0;
                foreach ($assignments as $assignment) {
                    $totalJam += $assignment->created_at->diffInHours($assignment->tanggal_diterima);
                }
                $avgWaktuPengiriman = $totalJam / $assignments->count();
            }
        }
        
        // Statistik kurir tersedia - TANPA MENGGUNAKAN SCOPE tersedia()
        $kurirTersedia = User::where('role', 'kurir')
            ->where('is_tersedia', 1)
            ->count();
            
        $totalKurir = User::where('role', 'kurir')->count();
        
        return [
            'assignment' => [
                'ditugaskan' => $assignmentStats['ditugaskan'] ?? 0,
                'dijemput' => $assignmentStats['dijemput'] ?? 0,
                'diantar' => $assignmentStats['diantar'] ?? 0,
                'selesai' => $assignmentStats['selesai'] ?? 0,
                'total' => array_sum($assignmentStats)
            ],
            'kurir_terlibat' => $kurirTerlibat,
            'kurir_tersedia' => $kurirTersedia,
            'total_kurir' => $totalKurir,
            'rata_rata_pengiriman' => round($avgWaktuPengiriman, 1),
            'persentase_tersedia' => $totalKurir > 0 ? round(($kurirTersedia / $totalKurir) * 100, 1) : 0
        ];
    }
}