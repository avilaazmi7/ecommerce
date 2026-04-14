<?php

namespace App\Http\Controllers;

use App\Models\KurirAssignment;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class KurirController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:kurir');
    }

    /**
     * Ambil ID kurir yang sedang login
     * Primary key di tabel users adalah 'ID' (kapital)
     */
    private function getKurirId()
    {
        return Auth::user()->getAttribute('ID');
    }

    /**
     * Dashboard kurir
     */
    public function index()
    {
        $kurirId = $this->getKurirId();

        $penugasan = KurirAssignment::with([
            'pesanan.user',
            'pesanan.detail.produk',
            'pesanan.alamat'
        ])
            ->where('kurir_id', $kurirId)
            ->latest()
            ->get();

        $statistik = [
            'ditugaskan' => $penugasan->where('status', 'ditugaskan')->count(),
            'dijemput'   => $penugasan->where('status', 'dijemput')->count(),
            'diantar'    => $penugasan->where('status', 'diantar')->count(),
            'selesai'    => $penugasan->where('status', 'selesai')->count(),
        ];

        $aktivitasTerbaru = $penugasan->where('status', '!=', 'selesai')->take(5);

        return view('kurir.dashboard', compact('penugasan', 'statistik', 'aktivitasTerbaru'));
    }

    /**
     * Detail penugasan
     */
    public function show($id)
    {
        $kurirId = $this->getKurirId();

        $assignment = KurirAssignment::with([
            'pesanan.user',
            'pesanan.detail.produk',
            'pesanan.alamat.province',
            'pesanan.alamat.city',
            'pesanan.alamat.district',
            'pesanan.alamat.village',
            'pesanan.pembayaran'
        ])
            ->where('kurir_id', $kurirId)
            ->findOrFail($id);

        return view('kurir.detail', compact('assignment'));
    }

    /**
     * Update status penugasan
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'     => 'required|in:dijemput,diantar,selesai',
            'foto_bukti' => 'required_if:status,selesai|image|mimes:jpeg,png,jpg|max:2048',
            'catatan'    => 'nullable|string|max:500'
        ]);

        $kurirId = $this->getKurirId();

        DB::beginTransaction();

        try {
            $assignment = KurirAssignment::where('kurir_id', $kurirId)
                ->findOrFail($id);

            if (!$assignment->canUpdateTo($request->status)) {
                return redirect()->back()
                    ->with('error', 'Status tidak valid. Anda harus mengikuti alur yang benar.');
            }

            $oldStatus = $assignment->status;
            $assignment->status  = $request->status;
            $assignment->catatan = $request->catatan;

            // ========== LOGIKA UPDATE STATUS PESANAN ==========
            
            // STATUS: DIJEMPUT (dari ditugaskan ke dijemput)
            if ($oldStatus == 'ditugaskan' && $request->status == 'dijemput') {
                // Catat waktu dijemput
                $assignment->tanggal_diterima = now();
                
                // Ubah status pesanan dari DIPROSES menjadi DIKIRIM
                $assignment->pesanan->status = 'dikirim';
                $assignment->pesanan->tanggal_pengiriman = now();
                $assignment->pesanan->save();
                
                Log::info('Kurir menjemput pesanan - status pesanan diubah ke DIKIRIM', [
                    'pesanan_id' => $assignment->pesanan_id,
                    'kurir_id' => $kurirId
                ]);
            }
            
            // STATUS: DIANTAR (dari dijemput ke diantar)
            else if ($oldStatus == 'dijemput' && $request->status == 'diantar') {
                // Catat waktu diantar
                $assignment->tanggal_diterima = now();
                // Status pesanan tetap DIKIRIM
            }
            
            // STATUS: SELESAI (dari diantar ke selesai)
            else if ($request->status == 'selesai') {
                if ($request->hasFile('foto_bukti')) {
                    $path = $request->file('foto_bukti')->store('bukti_pengiriman', 'public');
                    $assignment->foto_bukti = $path;
                }

                $assignment->tanggal_diterima = now();

                // PERUBAHAN: Status pesanan tetap DIKIRIM (menunggu konfirmasi user)
                // Jangan ubah ke selesai dulu
                // $assignment->pesanan->status = 'selesai';
                // $assignment->pesanan->tanggal_selesai = now();
                // $assignment->pesanan->save();
                
                // Kita hanya mencatat bahwa kurir sudah menyelesaikan pengiriman
                // Status pesanan akan diubah oleh user saat mengkonfirmasi
                
                Log::info('Kurir menyelesaikan pengiriman - menunggu konfirmasi user', [
                    'pesanan_id' => $assignment->pesanan_id,
                    'kurir_id' => $kurirId
                ]);
            }

            $assignment->save();

            DB::commit();

            $statusMessages = [
                'dijemput' => 'dijemput (pesanan dalam perjalanan)',
                'diantar' => 'diantar',
                'selesai' => 'selesai (menunggu konfirmasi penerimaan dari pembeli)'
            ];

            return redirect()->route('kurir.dashboard')
                ->with('success', 'Status berhasil diperbarui menjadi ' . $statusMessages[$request->status]);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Lokasi pengiriman untuk peta
     */
    public function getLocation($id)
    {
        $kurirId = $this->getKurirId();

        $assignment = KurirAssignment::with('pesanan.alamat', 'pesanan.user')
            ->where('kurir_id', $kurirId)
            ->findOrFail($id);

        return response()->json([
            'latitude'       => $assignment->pesanan->alamat->latitude ?? -6.2088,
            'longitude'      => $assignment->pesanan->alamat->longitude ?? 106.8456,
            'alamat_lengkap' => $assignment->pesanan->alamat->alamat_lengkap ?? '',
            'nama_penerima'  => $assignment->pesanan->user->name ?? '',
            'no_hp_penerima' => $assignment->pesanan->user->no_hp ?? ''
        ]);
    }

    /**
     * Riwayat pengiriman selesai
     */
    public function history()
    {
        $kurirId = $this->getKurirId();

        $history = KurirAssignment::with(['pesanan.user', 'pesanan.detail.produk'])
            ->where('kurir_id', $kurirId)
            ->where('status', 'selesai')
            ->latest('tanggal_diterima')
            ->paginate(10);

        return view('kurir.history', compact('history'));
    }
}