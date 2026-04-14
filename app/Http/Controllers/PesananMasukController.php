<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\KurirAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // <-- TAMBAHKAN BARIS INI


class PesananMasukController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Auto-fix kurir_id yang salah di tabel kurir_assignments.
     */
    private function fixKurirAssignments()
    {
        $kurirs        = User::where('role', 'kurir')->get();
        $validKurirIds = $kurirs->pluck('ID')->toArray();

        if (empty($validKurirIds)) return;

        $invalidAssignments = KurirAssignment::whereNotIn('kurir_id', $validKurirIds)->get();

        if ($invalidAssignments->isEmpty()) return;

        foreach ($invalidAssignments as $assignment) {
            $pesanan = Pesanan::find($assignment->pesanan_id);
            if (!$pesanan) continue;

            if ($pesanan->kurir_id && in_array($pesanan->kurir_id, $validKurirIds)) {
                $assignment->kurir_id = $pesanan->kurir_id;
                $assignment->save();
                continue;
            }

            $nonKurirMinId = DB::table('users')->where('role', '!=', 'kurir')->min('ID') ?? 0;
            $kurirIndex    = $assignment->kurir_id - $nonKurirMinId - 1;
            $sortedKurirs  = $kurirs->sortBy('ID')->values();

            if (isset($sortedKurirs[$kurirIndex])) {
                $assignment->kurir_id = $sortedKurirs[$kurirIndex]->getAttribute('ID');
            } else {
                $assignment->kurir_id = $sortedKurirs->first()->getAttribute('ID');
            }

            $assignment->save();

            $pesanan->kurir_id = $assignment->kurir_id;
            $pesanan->save();
        }
    }

    // =========================
    // INDEX
    // =========================
    public function index()
    {
        $this->fixKurirAssignments();

        $pesanan = Pesanan::with([
            'user',
            'kurir',
            'detail.produk' => function ($query) {
                $query->where('user_id', auth()->id());
            },
            'alamat',
            'pembayaran',
            'kurirAssignment',
        ])
            ->whereHas('detail.produk', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        $totalPesanan      = $pesanan->count();
        $pesananMenunggu   = $pesanan->whereIn('status', ['pending', 'dibayar'])->count();
        $pesananDiproses   = $pesanan->where('status', 'diproses')->count();
        $pesananDikirim    = $pesanan->where('status', 'dikirim')->count();
        $pesananSelesai    = $pesanan->where('status', 'selesai')->count();
        $pesananDibatalkan = $pesanan->where('status', 'dibatalkan')->count();

        $daftarKurir = User::where('role', 'kurir')->get();

        return view('pesanan.pesanan_masuk', compact(
            'pesanan',
            'totalPesanan',
            'pesananMenunggu',
            'pesananDiproses',
            'pesananDikirim',
            'pesananSelesai',
            'pesananDibatalkan',
            'daftarKurir'
        ));
    }

    // =========================
    // PILIH KURIR
    // =========================
    public function pilihKurir($id)
    {
        $pesanan = Pesanan::with('detail.produk')->findOrFail($id);

        $hasMyProduct = $pesanan->detail->contains(function ($detail) {
            return $detail->produk && $detail->produk->user_id == auth()->id();
        });

        if (!$hasMyProduct) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini');
        }

        if ($pesanan->status !== 'dibayar') {
            return redirect()->route('pesanan.masuk.index')
                ->with('error', 'Pesanan belum dibayar atau tidak dapat diproses.');
        }

        $daftarKurir = User::where('role', 'kurir')->get();

        return view('pesanan.pilih_kurir', compact('pesanan', 'daftarKurir'));
    }

    // =========================
    // PROSES DENGAN KURIR
    // =========================
    public function prosesDenganKurir(Request $request, $id)
    {
        $request->validate([
            'kurir_id' => 'required|exists:users,ID',
        ]);

        $kurir = User::where('ID', $request->kurir_id)->where('role', 'kurir')->first();
        if (!$kurir) {
            return redirect()->back()->with('error', 'Kurir tidak valid.');
        }

        DB::beginTransaction();

        try {
            $pesanan = Pesanan::with('detail.produk')->findOrFail($id);

            $hasMyProduct = $pesanan->detail->contains(function ($detail) {
                return $detail->produk && $detail->produk->user_id == auth()->id();
            });

            if (!$hasMyProduct) {
                return redirect()->back()
                    ->with('error', 'Anda tidak memiliki akses ke pesanan ini');
            }

            if ($pesanan->status !== 'dibayar') {
                return redirect()->back()
                    ->with('error', 'Pesanan belum dibayar atau tidak dapat diproses.');
            }

            $pesanan->status   = 'diproses';
            $pesanan->kurir_id = $kurir->getAttribute('ID');
            $pesanan->save();

            KurirAssignment::create([
                'pesanan_id' => $pesanan->id,
                'kurir_id'   => $kurir->getAttribute('ID'),
                'status'     => 'ditugaskan',
            ]);

            DB::commit();

            return redirect()->route('pesanan.masuk.index')
                ->with('success', 'Pesanan berhasil diproses dan ditugaskan ke kurir: ' . $kurir->name);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memproses pesanan: ' . $e->getMessage())
                ->withInput();
        }
    }

    // =========================
    // PROSES (REDIRECT KE PILIH KURIR)
    // =========================
    public function proses($id)
    {
        return redirect()->route('pesanan.masuk.pilih-kurir', $id);
    }

    // =========================
    // DETAIL PESANAN MASUK
    // =========================
    public function show($id)
    {
        $pesanan = Pesanan::with([
            'user',
            'kurir',
            'detail.produk',
            'alamat.province',
            'alamat.city',
            'alamat.district',
            'alamat.village',
            'pembayaran',
            'kurirAssignment.kurir',
        ])->findOrFail($id);

        $hasMyProduct = $pesanan->detail->contains(function ($detail) {
            return $detail->produk && $detail->produk->user_id == auth()->id();
        });

        if (!$hasMyProduct) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini');
        }

        return view('pesanan.pesanan_masuk_detail', compact('pesanan'));
    }

    // =========================
    // ASSIGN KURIR MANUAL
    // =========================
    public function assignKurirManual(Request $request, $id)
    {
        $request->validate([
            'kurir_id' => 'required|exists:users,ID',
        ]);

        DB::beginTransaction();

        try {
            $pesanan = Pesanan::findOrFail($id);

            $hasMyProduct = $pesanan->detail->contains(function ($detail) {
                return $detail->produk && $detail->produk->user_id == auth()->id();
            });

            if (!$hasMyProduct) {
                return redirect()->back()
                    ->with('error', 'Anda tidak memiliki akses ke pesanan ini');
            }

            $kurir = User::where('ID', $request->kurir_id)->where('role', 'kurir')->firstOrFail();

            $pesanan->kurir_id = $kurir->getAttribute('ID');
            $pesanan->status   = 'diproses';
            $pesanan->save();

            KurirAssignment::updateOrCreate(
                ['pesanan_id' => $pesanan->id],
                [
                    'kurir_id' => $kurir->getAttribute('ID'),
                    'status'   => 'ditugaskan',
                ]
            );

            DB::commit();

            return redirect()->route('pesanan.masuk.show', $id)
                ->with('success', 'Kurir berhasil ditugaskan, status pesanan: DIPROSES');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menugaskan kurir: ' . $e->getMessage());
        }
    }

    // =========================
    // SELESAIKAN PESANAN
    // =========================
    public function selesai($id)
    {
        DB::beginTransaction();

        try {
            $pesanan = Pesanan::with('detail.produk')->findOrFail($id);

            $hasMyProduct = $pesanan->detail->contains(function ($detail) {
                return $detail->produk && $detail->produk->user_id == auth()->id();
            });

            if (!$hasMyProduct) {
                return redirect()->back()
                    ->with('error', 'Anda tidak memiliki akses ke pesanan ini');
            }

            if ($pesanan->status !== 'dikirim') {
                return redirect()->back()
                    ->with('error', 'Pesanan hanya bisa diselesaikan jika statusnya DIKIRIM');
            }

            $pesanan->status = 'selesai';
            $pesanan->save();

            DB::commit();

            return redirect()->route('pesanan.masuk.index')
                ->with('success', 'Pesanan berhasil diselesaikan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyelesaikan pesanan: ' . $e->getMessage());
        }
    }

    // Tambahkan method ini di dalam class PesananMasukController

// =========================
// CETAK RESI UNTUK SELLER
// =========================
public function cetakResi($id)
{
    $pesanan = Pesanan::with([
        'user',
        'detail.produk',
        'alamat.province',
        'alamat.city',
        'alamat.district',
        'alamat.village',
        'pembayaran',
        'kurirAssignment',
    ])->findOrFail($id);

    // Cek apakah seller memiliki akses ke pesanan ini
    $hasMyProduct = $pesanan->detail->contains(function ($detail) {
        return $detail->produk && $detail->produk->user_id == auth()->id();
    });

    if (!$hasMyProduct) {
        abort(403, 'Anda tidak memiliki akses ke pesanan ini');
    }

    if (!in_array($pesanan->status, ['dibayar', 'diproses', 'dikirim', 'selesai'])) {
        return back()->with('error', 'Resi hanya tersedia untuk pesanan yang sudah dibayar.');
    }

    $toko = null;
    if ($pesanan->detail->isNotEmpty() && $pesanan->detail->first()->produk) {
        $toko = \App\Models\Toko::with('province')
            ->where('user_id', auth()->id())
            ->first();
    }

    $subtotalProduk = $pesanan->detail->sum(fn($d) => $d->harga * $d->qty);

    $diskon = 0;
    $keteranganDiskon = null;
    $subtotalSetelahDiskon = $subtotalProduk;

    if ($pesanan->catatan) {
        $catatan = json_decode($pesanan->catatan, true);
        if (isset($catatan['diskon'])) {
            $diskon = $catatan['diskon'];
            $keteranganDiskon = $catatan['keterangan'] ?? null;
            $subtotalSetelahDiskon = $catatan['subtotal_setelah_diskon'] ?? $subtotalProduk;
        }
    }

    $ongkir = $pesanan->total_harga - $subtotalSetelahDiskon;

    $pdf = Pdf::loadView('pesanan.resi', compact(
        'pesanan', 'toko', 'subtotalProduk', 'ongkir',
        'diskon', 'keteranganDiskon', 'subtotalSetelahDiskon'
    ))
        ->setPaper('A5', 'portrait')
        ->setOptions([
            'defaultFont' => 'Arial, sans-serif',
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'dpi' => 96,
        ]);

    if (request()->get('preview') == '1') {
        return $pdf->stream('resi-' . $pesanan->kode_pesanan . '.pdf');
    }

    return $pdf->download('resi-' . $pesanan->kode_pesanan . '.pdf');
}
}