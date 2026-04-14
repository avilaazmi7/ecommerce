<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function __construct()
    {
        // Semua method harus auth kecuali method publik
        $this->middleware('auth')->except([
            'welcome',
            'publicIndex',
            'publicShow',
            'publicByKategori'
        ]);

        // Hanya penjual yang bisa CRUD produk (create, store, edit, update, destroy)
        $this->middleware('role:penjual')->only([
            'create',
            'store',
            'edit',
            'update',
            'destroy'
        ]);
    }

public function index()
{
    // Ambil semua produk beserta jumlah terjualnya
    $query = Produk::with(['kategori'])->withSum(['detailPesanan as total_terjual' => function($q) {
        $q->whereHas('pesanan', function($q2) {
            $q2->whereIn('status', ['selesai','dibayar','diproses','dikirim']);
        });
    }], 'qty');

    // Default urutkan berdasarkan yang terbaru di database
    $produks = $query->latest()->get();
    $kategoris = Kategori::orderBy('nama')->get();

    return view('produk.index', compact('produks', 'kategoris'));
}

    public function create()
    {
        $kategori = Kategori::all();
        return view('produk.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required',
            'nama_produk' => 'required',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric',
            'berat'       => 'nullable|numeric',
        ]);

        // ================= FOTO PER WARNA =================
        $fotoData = [];

       if ($request->has('warna')) {
    // Ambil 1 foto pertama yang diupload dari semua varian
    $pathFotoUtama = null;
    foreach ($request->warna as $i => $warna) {
        if ($request->hasFile("foto.$i.0") && !$pathFotoUtama) {
            $pathFotoUtama = $request->file("foto.$i.0")->store('produk', 'public');
            break;
        }
    }

    foreach ($request->warna as $i => $warna) {
        if (!$warna) continue;

        if ($request->hasFile("foto.$i.0")) {
            $path = $request->file("foto.$i.0")->store('produk', 'public');
            $fotoData[] = $warna . ':' . $path;
        } elseif ($pathFotoUtama) {
            // Warna tanpa foto pakai foto utama
            $fotoData[] = $warna . ':' . $pathFotoUtama;
        } else {
            $fotoData[] = $warna . ':';
        }
    }
}
        // ================= UKURAN =================
        $ukuran = is_array($request->ukuran)
            ? implode(',', $request->ukuran)
            : null;

        Produk::create([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_produk,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'berat'       => $request->berat ?? 0,
            'ukuran'      => $ukuran,
            'warna'       => is_array($request->warna) ? implode(',', array_filter($request->warna)) : null,
            'foto'        => count($fotoData) ? implode('|', $fotoData) : null,
            'status'      => 'aktif',
            'rating'      => 0,
            'terjual'     => 0,
            'user_id'     => auth()->id()
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Produk $produk)
    {
        $kategori = Kategori::all();
        return view('produk.edit', compact('produk', 'kategori'));
    }

public function update(Request $request, Produk $produk)
{
    $request->validate([
        'kategori_id' => 'required',
        'nama_produk' => 'required',
        'harga'       => 'required|numeric',
        'stok'        => 'required|numeric',
        'berat'       => 'nullable|numeric',
    ]);

    // ================= FOTO PER WARNA =================
    $fotoData = [];
    $adaFotoBaru = false;

    if ($request->has('warna')) {
        foreach ($request->warna as $i => $warna) {
            if (!$warna) continue;

            if ($request->hasFile("foto.$i.0")) {
                $adaFotoBaru = true;
                $path = $request->file("foto.$i.0")->store('produk', 'public');
                $fotoData[] = $warna . ':' . $path;
            } else {
                $fotoData[] = $warna . ':';
            }
        }
    }

    // Hapus foto lama hanya jika ada foto baru
    if ($adaFotoBaru && $produk->foto) {
        foreach (explode('|', $produk->foto) as $item) {
            $item = trim($item);
            if (str_contains($item, ':')) {
                [, $path] = explode(':', $item, 2);
                if ($path) Storage::disk('public')->delete(trim($path));
            }
        }
    }

    // ================= UKURAN =================
    $ukuran = is_array($request->ukuran)
        ? implode(',', $request->ukuran)
        : null;

    $updateData = [
        'kategori_id' => $request->kategori_id,
        'nama_produk' => $request->nama_produk,
        'deskripsi'   => $request->deskripsi,
        'harga'       => $request->harga,
        'stok'        => $request->stok,
        'berat'       => $request->berat ?? 0,
        'ukuran'      => $ukuran,
        'warna'       => is_array($request->warna) ? implode(',', array_filter($request->warna)) : null,
        'status'      => $request->status ?? $produk->status,
    ];

    // Update foto hanya jika ada perubahan warna/foto
    if (count($fotoData)) {
        $updateData['foto'] = implode('|', $fotoData);
    }
    // Jika tidak ada warna sama sekali, kosongkan foto
    if (!$request->has('warna') || empty(array_filter($request->warna ?? []))) {
        $updateData['foto'] = null;
    }

    $produk->update($updateData);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate');
}

public function show($id)
{
    $produk = Produk::with('kategori')->findOrFail($id);


    // ================= PARSE FOTO =================
    $fotoParsed = [];
    $allFoto = [];

    if ($produk->foto) {
        foreach (explode('|', $produk->foto) as $item) {
            $item = trim($item);
            if (str_contains($item, ':')) {
                [$warna, $path] = explode(':', $item, 2);
                $warna = trim($warna);
                $path = trim($path);
                $fotoParsed[$warna] = $path;
                if ($path) $allFoto[] = $path;
            } elseif ($item) {
                $allFoto[] = $item;
            }
        }
    }

    // Parse ukuran
    $ukuranArr = [];
    if (!empty($produk->ukuran)) {
        if (str_contains($produk->ukuran, '|')) {
            $ukuranArr = array_map('trim', explode('|', $produk->ukuran));
        } elseif (str_contains($produk->ukuran, ',')) {
            $ukuranArr = array_map('trim', explode(',', $produk->ukuran));
        } else {
            $ukuranArr = [trim($produk->ukuran)];
        }
    }

    // Parse warna
    $warnaArr = [];
    if (!empty($produk->warna)) {
        if (str_contains($produk->warna, '|')) {
            $warnaArr = array_map('trim', explode('|', $produk->warna));
        } elseif (str_contains($produk->warna, ',')) {
            $warnaArr = array_map('trim', explode(',', $produk->warna));
        } else {
            $warnaArr = [trim($produk->warna)];
        }
    }

    return view('produk.show', compact('produk', 'fotoParsed', 'allFoto', 'ukuranArr', 'warnaArr'));
}

    public function destroy(Produk $produk)
    {
        // Hapus foto dari storage
        if ($produk->foto) {
            foreach (explode('|', $produk->foto) as $item) {
                if (str_contains($item, ':')) {
                    [, $path] = explode(':', $item);
                    Storage::disk('public')->delete($path);
                }
            }
        }

        $produk->delete();

return redirect()->route('produk.index')
    ->with('success', 'Produk berhasil dihapus');
    }

    public function publicIndex()
    {
        $produks = Produk::with('kategori')
            ->where('status', 'aktif')
            ->latest()
            ->paginate(12);

        return view('produk.public-index', compact('produks'));
    }

    public function publicByKategori($id = null)
    {
        if ($id) {
            $kategori = Kategori::findOrFail($id);
            $produks = Produk::with('kategori')
                ->where('kategori_id', $id)
                ->where('status', 'aktif')
                ->latest()
                ->paginate(12);
        } else {
            $kategori = null;
            $produks = Produk::with('kategori')
                ->where('status', 'aktif')
                ->latest()
                ->paginate(12);
        }

        $kategoris = Kategori::all();

        return view('produk.public-by-kategori', compact('produks', 'kategoris', 'kategori'));
    }

    public function publicShow($id)
    {
        $produk = Produk::with('kategori')->findOrFail($id);

        // Parse foto
        $fotoParsed = [];
        $allFoto = [];

        if ($produk->foto) {
            foreach (explode('|', $produk->foto) as $item) {
                if (str_contains($item, ':')) {
                    [$warna, $path] = explode(':', $item);
                    $fotoParsed[$warna] = $path;
                    $allFoto[] = $path;
                } else {
                    $allFoto[] = $item;
                }
            }
        }

        // Parse ukuran
        $ukuranArr = [];
        if (!empty($produk->ukuran)) {
            if (str_contains($produk->ukuran, '|')) {
                $ukuranArr = array_map('trim', explode('|', $produk->ukuran));
            } elseif (str_contains($produk->ukuran, ',')) {
                $ukuranArr = array_map('trim', explode(',', $produk->ukuran));
            } else {
                $ukuranArr = [trim($produk->ukuran)];
            }
        }

        // Produk terkait
        $produkTerkaits = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->where('status', 'aktif')
            ->limit(4)
            ->get();

        return view('produk.public-show', compact('produk', 'fotoParsed', 'allFoto', 'ukuranArr', 'produkTerkaits'));
    }

    public function welcome()
    {
        // Ambil produk terbaru untuk ditampilkan di halaman welcome
        $produkTerbaru = Produk::with('kategori')
            ->where('status', 'aktif')
            ->latest()
            ->take(8)
            ->get();

        // Produk unggulan (bisa disesuaikan)
        $produkUnggulan = Produk::with('kategori')
            ->where('status', 'aktif')
            ->inRandomOrder()
            ->take(4)
            ->get();

        // Kategori untuk navigasi
        $kategoris = Kategori::all();

        // Statistik toko
        $totalProduk = Produk::where('status', 'aktif')->count();
        $totalTerjual = Produk::sum('terjual') ?? 0;

        return view('welcome', compact(
            'produkTerbaru',
            'produkUnggulan',
            'kategoris',
            'totalProduk',
            'totalTerjual'
        ));
    }
    
}
