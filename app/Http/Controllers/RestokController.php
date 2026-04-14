<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\RestokLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RestokController extends Controller
{
    public function __construct()
    {
        // Pastikan middleware 'auth' dan 'role' sudah terdaftar di Kernel.php
        $this->middleware(['auth', 'role:penjual']);
    }

    /**
     * Halaman daftar produk hampir habis (stok <= 5)
     */
    public function index()
    {
        $userId = auth()->id();

        // Produk milik penjual yang login dengan stok <= 5
        $produksHampirHabis = Produk::with('kategori')
            ->where('user_id', $userId)
            ->where('stok', '<=', 5)
            ->where('status', 'aktif')
            ->orderBy('stok', 'asc')
            ->get();

        // Semua produk milik penjual untuk dropdown modal (ID & Nama saja agar ringan)
        $semuaProduk = Produk::select('id', 'nama_produk', 'stok')
            ->where('user_id', $userId)
            ->where('status', 'aktif')
            ->orderBy('nama_produk', 'asc')
            ->get();

        // Riwayat restok terbaru milik produk si penjual
        $riwayatRestok = RestokLog::with('produk:id,nama_produk')
            ->whereHas('produk', function($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->latest()
            ->take(10)
            ->get();

        return view('restok.index', compact('produksHampirHabis', 'semuaProduk', 'riwayatRestok'));
    }

    /**
     * Halaman restok untuk 1 produk spesifik
     */
    public function show($id)
    {
        $produk = Produk::where('user_id', auth()->id())
            ->findOrFail($id);

        $riwayat = RestokLog::with('user:id,name')
            ->where('produk_id', $id)
            ->latest()
            ->paginate(10); // Menggunakan paginate lebih baik untuk riwayat panjang

        return view('restok.show', compact('produk', 'riwayat'));
    }

    /**
     * Proses tambah stok dengan Database Transaction
     */
    public function store(Request $request)
    {
        $request->validate([
            'produk_id'    => 'required|exists:produks,id',
            'jumlah_tambah'=> 'required|integer|min:1|max:10000',
            'catatan'      => 'nullable|string|max:255',
        ], [
            'produk_id.required'     => 'Produk harus dipilih.',
            'jumlah_tambah.required' => 'Jumlah tambah stok harus diisi.',
            'jumlah_tambah.min'      => 'Jumlah tambah minimal 1.',
        ]);

        // Cari produk dan pastikan milik user yang login
        $produk = Produk::where('user_id', auth()->id())
            ->findOrFail($request->produk_id);

        try {
            // Gunakan Transaction agar data konsisten
            DB::beginTransaction();

            $stokSebelum  = $produk->stok;
            $jumlahTambah = (int) $request->jumlah_tambah;
            $stokSesudah  = $stokSebelum + $jumlahTambah;

            // 1. Update stok produk
            $produk->update(['stok' => $stokSesudah]);

            // 2. Simpan log restok
            RestokLog::create([
                'produk_id'     => $produk->id,
                'user_id'       => auth()->id(),
                'stok_sebelum'  => $stokSebelum,
                'jumlah_tambah' => $jumlahTambah,
                'stok_sesudah'  => $stokSesudah,
                'catatan'       => $request->catatan,
            ]);

            DB::commit();

            return redirect()
                ->route('restok.index')
                ->with('success', "Stok \"{$produk->nama_produk}\" berhasil ditambah. Stok saat ini: {$stokSesudah}.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Gagal Restok: " . $e->getMessage());
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem saat menambah stok.');
        }
    }

    /**
     * API: Count Notifikasi
     */
    public function countNotifikasi()
    {
        $count = Produk::where('user_id', auth()->id())
            ->where('stok', '<=', 5)
            ->where('status', 'aktif')
            ->count();

        return response()->json(['count' => $count]);
    }

    /**
     * API: List Notifikasi
     */
    public function listNotifikasi()
    {
        $produks = Produk::where('user_id', auth()->id())
            ->where('stok', '<=', 5)
            ->where('status', 'aktif')
            ->orderBy('stok', 'asc')
            ->get(['id', 'nama_produk', 'stok']);

        return response()->json($produks);
    }
}