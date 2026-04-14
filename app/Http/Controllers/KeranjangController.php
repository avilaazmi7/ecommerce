<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Keranjang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class KeranjangController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:user']);
    }

    public function index()
    {
        $keranjangs = Keranjang::with('produk')
            ->where('user_id', auth()->id())
            ->get();

        $total = $keranjangs->sum(function ($item) {
            return $item->jumlah * ($item->produk->harga ?? 0);
        });

        return view('keranjang.index', compact('keranjangs', 'total'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah'    => 'required|integer|min:1',
            'warna'     => 'nullable|string',
            'ukuran'    => 'nullable|string',
        ]);

        $existingCart = Keranjang::where('user_id', Auth::id())
            ->where('produk_id', $request->produk_id)
            ->where('warna', $request->warna)
            ->where('ukuran', $request->ukuran)
            ->first();

        if ($existingCart) {
            $existingCart->jumlah += $request->jumlah;
            $existingCart->save();
            return redirect()->route('keranjang.index')->with('success', 'Jumlah produk di keranjang diperbarui');
        }

        Keranjang::create([
            'user_id'   => Auth::id(),
            'produk_id' => $request->produk_id,
            'jumlah'    => $request->jumlah,
            'warna'     => $request->warna,
            'ukuran'    => $request->ukuran,
        ]);

        return redirect()->route('keranjang.index')->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $keranjang = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->where('keranjang_id', $id) // ← pakai keranjang_id
            ->firstOrFail();

        $keranjang->jumlah = $request->jumlah;
        $keranjang->save();

        $subtotal = $keranjang->jumlah * $keranjang->produk->harga;

        $total = Keranjang::with('produk')
            ->where('user_id', Auth::id())
            ->get()
            ->sum(fn($item) => $item->jumlah * $item->produk->harga);

        return response()->json([
            'jumlah'   => $keranjang->jumlah,
            'subtotal' => $subtotal,
            'total'    => $total
        ]);
    }

    public function destroy($id)
    {
        try {
            // ← pakai keranjang_id bukan id
            $keranjang = Keranjang::where('user_id', Auth::id())
                ->where('keranjang_id', $id)
                ->firstOrFail();

            $keranjang->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function deleteMultiple(Request $request)
    {
        try {
            $ids = $request->ids;

            Log::info('Delete multiple IDs: ', ['ids' => $ids]);

            if (is_string($ids)) {
                $ids = explode(',', $ids);
            }

            if (is_array($ids) && !empty($ids)) {
                $ids = array_map('intval', $ids);

                $validIds = Keranjang::where('user_id', Auth::id())
                    ->whereIn('keranjang_id', $ids) // ← pakai keranjang_id
                    ->pluck('keranjang_id')          // ← pakai keranjang_id
                    ->toArray();

                if (empty($validIds)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tidak ada item valid yang ditemukan'
                    ], 404);
                }

                $deleted = Keranjang::where('user_id', Auth::id())
                    ->whereIn('keranjang_id', $validIds) // ← pakai keranjang_id
                    ->delete();

                return response()->json([
                    'success' => true,
                    'message' => $deleted . ' item berhasil dihapus',
                    'deleted' => $deleted
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Tidak ada item yang dipilih'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error delete multiple: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus item: ' . $e->getMessage()
            ], 500);
        }
    }
}