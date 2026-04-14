<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_produk }} - {{ config('app.name', 'Glow Beauty') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', 'Inter', sans-serif; }

        .btn-primary {
            background: linear-gradient(135deg, #f472b6 0%, #ec489a 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(244, 114, 182, 0.35);
        }

        .thumbnail-img {
            cursor: pointer;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }
        .thumbnail-img:hover { border-color: #f9a8d4; }
        .thumbnail-img.active { border-color: #f472b6; }

        .warna-btn {
            transition: all 0.2s ease;
            border: 2px solid #fbcfe8;
        }
        .warna-btn:hover { border-color: #f9a8d4; }
        .warna-btn.active {
            border-color: #f472b6;
            background: #fef2f8;
            color: #ec489a;
            font-weight: 600;
            box-shadow: 0 0 0 3px rgba(244,114,182,0.15);
        }

        .ukuran-btn {
            transition: all 0.2s ease;
            border: 2px solid #fbcfe8;
        }
        .ukuran-btn:hover { border-color: #f9a8d4; color: #ec489a; }
        .ukuran-btn.active {
            border-color: #f472b6;
            background: #fef2f8;
            color: #ec489a;
            font-weight: 600;
        }

        .product-card {
            transition: all 0.3s ease;
            border: 1px solid #fbcfe8;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(244, 114, 182, 0.15);
            border-color: #f9a8d4;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-in { animation: fadeIn 0.45s ease forwards; }

        #mainImage {
            object-fit: contain !important;
            padding: 8px;
            background: white;
        }

        .thumbnail-img {
            object-fit: contain !important;
            background: white;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .bg-gradient-pink {
            background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%);
        }
        
        .border-pink-light {
            border-color: #fbcfe8;
        }
    </style>
</head>
<body class="bg-gradient-pink">

    {{-- ===== NAVBAR ===== --}}
    <nav class="bg-white/95 backdrop-blur-md border-b border-pink-light sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">

                <a href="/" class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                        <span class="text-white font-bold text-xl">✨</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-xl text-gray-800">{{ config('app.name', 'Glow Beauty') }}</h1>
                        <p class="text-xs text-pink-400">Skincare & Kecantikan</p>
                    </div>
                </a>

                <div class="flex items-center gap-4">


                    @auth
                        <a href="/keranjang" class="relative text-gray-600 hover:text-pink-600 transition text-xl">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                        <div class="relative">
                            <button onclick="document.getElementById('dropdownMenu').classList.toggle('hidden')"
                                    class="flex items-center gap-2">
                                <div class="w-9 h-9 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <span class="hidden md:block text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>
                            </button>
                            <div id="dropdownMenu"
                                 class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-pink-100 py-2 z-50">
                                <a href="/dashboard" class="block px-4 py-2 text-gray-700 hover:bg-pink-50">Dashboard</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-5 py-2 text-pink-600 border-2 border-pink-400 rounded-xl hover:bg-pink-500 hover:text-white transition font-medium">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-5 py-2 bg-gradient-to-r from-pink-400 to-pink-500 text-white rounded-xl hover:from-pink-500 hover:to-pink-600 transition font-medium shadow-md">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 fade-in">

            {{-- =========================================
                 KOLOM KIRI — FOTO
                 Controller passes:
                   $fotoParsed  = ['Merah' => 'produk/xxx.jpg', ...]
                   $allFoto     = ['produk/xxx.jpg', ...]
            ========================================= --}}
{{-- =========================================
     KOLOM KIRI — FOTO & ULASAN
========================================= --}}
<div>
    {{-- Main Image --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-4 relative"
         style="aspect-ratio: 1/1;">
        @if(count($allFoto) > 0)
            <img id="mainImage"
                 src="{{ asset('storage/' . $allFoto[0]) }}"
                 alt="{{ $produk->nama_produk }}"
                class="w-full h-full object-contain p-2"
                 onerror="this.style.display='none'; document.getElementById('noImgPlaceholder').classList.remove('hidden')">
            <div id="noImgPlaceholder"
                 class="hidden absolute inset-0 flex flex-col items-center justify-center bg-gray-100">
                <i class="fas fa-image text-gray-400 text-6xl mb-2"></i>
                <span class="text-gray-400 text-sm">Foto tidak tersedia</span>
            </div>
        @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-gray-100">
                <i class="fas fa-image text-gray-400 text-6xl mb-2"></i>
                <span class="text-gray-400 text-sm">Belum ada foto</span>
            </div>
        @endif
    </div>

    {{-- Thumbnails --}}
    @if(count($fotoParsed) > 1)
        {{-- Per-warna thumbnails --}}
        <div class="flex gap-3 overflow-x-auto pb-2">
            @foreach($fotoParsed as $warna => $path)
                <div class="flex-shrink-0 flex flex-col items-center gap-1">
                    <img src="{{ asset('storage/' . $path) }}"
                        alt="{{ $warna }}"
                        data-full-url="{{ asset('storage/' . $path) }}"
                        onclick="changeImage(this.getAttribute('data-full-url'), this)"
                        @class([
                            'thumbnail-img w-20 h-20 object-cover rounded-xl',
                            'active' => $loop->first
                        ])
                        onerror="this.style.display='none'">
                    <span class="text-xs text-gray-500 font-medium">{{ $warna }}</span>
                </div>
            @endforeach
        </div>
    @elseif(count($allFoto) > 1)
        {{-- Plain thumbnails when no warna labels --}}
        <div class="flex gap-3 overflow-x-auto pb-2">
            @foreach($allFoto as $i => $path)
                <img src="{{ asset('storage/' . $path) }}"
                    alt="Foto {{ $i + 1 }}"
                    data-src="{{ asset('storage/' . $path) }}"
                    onclick="changeImage(this.dataset.src, this)"
                    @class([
                        'thumbnail-img w-20 h-20 object-cover rounded-xl flex-shrink-0',
                        'active' => $i === 0
                    ])
                    onerror="this.style.display='none'">
            @endforeach
        </div>
    @endif

    {{-- ===== SECTION ULASAN PRODUK (LANGSUNG DI BAWAH FOTO) ===== --}}
    @php
        // Ambil data ulasan untuk produk ini
        $ulasanList = \App\Models\Ulasan::with('user')
            ->where('produk_id', $produk->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $jumlahUlasan = $ulasanList->count();
        $rataRating = $jumlahUlasan > 0 ? round($ulasanList->avg('bintang'), 1) : 0;
        
        // Statistik per bintang
        $ulasanData = [];
        for($i = 1; $i <= 5; $i++) {
            $ulasanData[$i] = $ulasanList->where('bintang', $i)->count();
        }
    @endphp

    <div class="mt-8 bg-white rounded-2xl shadow-md p-6 border border-pink-100">
        <div class="flex items-center justify-between mb-5">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-pink-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-star text-pink-500"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg">Ulasan Pembeli</h3>
                    <p class="text-sm text-gray-500">Rating & testimoni dari pembeli skincare</p>
                </div>
            </div>
            <div class="text-right">
                <span class="text-3xl font-bold text-pink-600">{{ number_format($rataRating, 1) }}</span>
                <span class="text-gray-400 text-sm">/5</span>
                <p class="text-xs text-gray-500">{{ $jumlahUlasan }} ulasan</p>
            </div>
        </div>

        {{-- Statistik Rating --}}
        <div class="space-y-2 mb-6">
            @for($b = 5; $b >= 1; $b--)
                @php
                    $count = $ulasanData[$b] ?? 0;
                    $percentage = $jumlahUlasan > 0 ? round(($count / $jumlahUlasan) * 100) : 0;
                @endphp
                <div class="flex items-center gap-2 text-sm">
                    <span class="w-8 text-gray-600">{{ $b }} <i class="fas fa-star text-yellow-400 text-xs ml-0.5"></i></span>
                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                        <div class="h-full bg-yellow-400 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <span class="w-10 text-gray-500 text-xs">{{ $count }}</span>
                </div>
            @endfor
        </div>

        {{-- Daftar Ulasan --}}
{{-- Daftar Ulasan --}}
@if($ulasanList->count() > 0)
    <div class="space-y-4 max-h-96 overflow-y-auto pr-2" id="ulasanContainer">
        @foreach($ulasanList as $index => $ulasan)
            @php
                $komentar = $ulasan->komentar ?? '';
                $uniqueId = 'ulasan_' . $produk->id . '_' . $ulasan->id;
            @endphp
            <div class="border-b border-pink-100 pb-4 last:border-0">
                <div class="flex items-start justify-between mb-2">
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-pink-100 to-pink-200 rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-pink-600 font-bold text-xs">{{ substr($ulasan->user->name ?? 'A', 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">{{ $ulasan->user->name ?? 'Anonymous' }}</p>
                            <div class="flex items-center gap-1 mt-0.5">
                                @for($s = 1; $s <= 5; $s++)
                                    @if($s <= $ulasan->bintang)
                                        <i class="fas fa-star text-yellow-400 text-xs"></i>
                                    @else
                                        <i class="far fa-star text-gray-300 text-xs"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                    <span class="text-xs text-gray-400">{{ $ulasan->created_at->diffForHumans() }}</span>
                </div>
                
                @if(!empty($komentar))
                    <div class="pl-10 w-full">
                       @if(strlen($komentar) > 50)
                            <div>
                                <p id="komentar-{{ $uniqueId }}"
                                class="text-sm text-gray-600 leading-relaxed"
                                style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 100%;">
                                    "{{ $komentar }}"
                                </p>
                                <button onclick="toggleKomentar('{{ $uniqueId }}')"
                                        class="text-pink-500 hover:text-pink-700 text-xs font-medium flex items-center gap-1 transition-colors mt-1">
                                    <span id="btn-text-{{ $uniqueId }}">Baca Selengkapnya</span>
                                    <i id="btn-icon-{{ $uniqueId }}" class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                                </button>
                            </div>
                        @else
                            <p class="text-sm text-gray-600 leading-relaxed" style="word-break: break-word;">"{{ $komentar }}"</p>
                        @endif
                    </div>
                @else
                    <p class="text-sm text-gray-400 italic pl-10 break-words whitespace-pre-wrap">Tidak ada komentar</p>
                @endif
            </div>
        @endforeach
    </div>
@else
    <div class="text-center py-8">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
            <i class="fas fa-star text-gray-400 text-2xl"></i>
        </div>
        <p class="text-gray-500 text-sm">Belum ada ulasan untuk produk skincare ini</p>
        <p class="text-xs text-gray-400 mt-1">Jadilah yang pertama memberikan ulasan</p>
    </div>
@endif
    </div>
</div>

<script>
function toggleKomentar(id) {
    const p = document.getElementById(`komentar-${id}`);
    const btnText = document.getElementById(`btn-text-${id}`);
    const btnIcon = document.getElementById(`btn-icon-${id}`);
    
    if (!p || !btnText || !btnIcon) return;
    
    const isCollapsed = p.style.whiteSpace === 'nowrap';
    if (isCollapsed) {
        p.style.whiteSpace = 'normal';
        p.style.overflow = 'visible';
        p.style.textOverflow = 'unset';
        p.style.wordBreak = 'break-word';
        btnText.textContent = 'Sembunyikan';
        btnIcon.style.transform = 'rotate(180deg)';
    } else {
        p.style.whiteSpace = 'nowrap';
        p.style.overflow = 'hidden';
        p.style.textOverflow = 'ellipsis';
        p.style.wordBreak = 'normal';
        btnText.textContent = 'Baca Selengkapnya';
        btnIcon.style.transform = 'rotate(0deg)';
    }
}
</script>

<style>
/* Teks satu baris dengan titik-titik di akhir */
.truncate {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Sembunyikan elemen */
.hidden {
    display: none !important;
}

/* Pastikan teks panjang membungkus ke bawah saat ditampilkan */
.break-words {
    overflow-wrap: break-word !important;
    word-wrap: break-word !important;
    word-break: break-word !important;
}

.whitespace-pre-wrap {
    white-space: normal !important;
}

/* Container komentar */
.pl-10 {
    padding-left: 2.5rem;
    width: 100%;
    max-width: 100%;
}

/* Tombol tidak boleh pindah baris */
.whitespace-nowrap {
    white-space: nowrap;
}
</style>
            {{-- =========================================
                 KOLOM KANAN — INFO PRODUK
            ========================================= --}}
            <div class="flex flex-col gap-5">

                {{-- Kategori badge --}}
                @if($produk->kategori)
                    <span class="inline-flex items-center gap-1.5 text-sm text-pink-600 bg-pink-50
                                 px-3 py-1 rounded-full w-fit font-medium border border-pink-100">
                        <i class="fas fa-folder text-xs"></i>
                        {{ $produk->kategori->nama }}
                    </span>
                @endif

                {{-- Nama Produk --}}
                <h1 class="text-3xl font-bold text-gray-900 leading-tight">
                    {{ $produk->nama_produk }}
                </h1>

                {{-- Stats: terjual & rating --}}
                <div class="flex items-center gap-5 text-sm text-gray-500">
                    @if(($produk->terjual ?? 0) > 0)
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-fire text-pink-400"></i>
                            {{ $produk->terjual }} terjual
                        </span>
                    @endif
                    @if(($produk->rating ?? 0) > 0)
                        <span class="flex items-center gap-1.5">
                            <i class="fas fa-star text-yellow-400"></i>
                            {{ number_format($produk->rating, 1) }}
                        </span>
                    @endif
                </div>

                {{-- Harga --}}
                <div class="bg-gradient-to-r from-pink-50 to-amber-50 rounded-2xl p-5 border border-pink-100">
                    <p class="text-sm text-gray-500 mb-1">Harga</p>
                    <p class="text-4xl font-bold text-pink-600">
                        Rp {{ number_format($produk->harga, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Stok & Berat --}}
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-xl p-4 border border-pink-100 shadow-sm">
                        <p class="text-xs text-gray-400 mb-1.5 uppercase tracking-wide font-medium">Stok</p>
                        @if($produk->stok > 10)
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-green-500 rounded-full"></span>
                                <span class="font-semibold text-gray-800">{{ $produk->stok }} tersedia</span>
                            </div>
                        @elseif($produk->stok > 0)
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-yellow-500 rounded-full animate-pulse"></span>
                                <span class="font-semibold text-yellow-700">Sisa {{ $produk->stok }}</span>
                            </div>
                        @else
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 bg-red-500 rounded-full"></span>
                                <span class="font-semibold text-red-600">Stok habis</span>
                            </div>
                        @endif
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-pink-100 shadow-sm">
                        <p class="text-xs text-gray-400 mb-1.5 uppercase tracking-wide font-medium">Berat</p>
                        <p class="font-semibold text-gray-800">{{ $produk->berat ?? 0 }} gram</p>
                    </div>
                </div>

                {{-- Pilih Warna ($fotoParsed keys are the color names) --}}
                @if(!empty($fotoParsed) && count($fotoParsed) > 0)
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">
                            Warna:
                            <span id="selectedWarnaLabel" class="text-pink-600 font-bold ml-1">—</span>
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($fotoParsed as $warna => $path)
                              <button type="button"
                                    data-warna="{{ $warna }}"
                                    data-image="{{ asset('storage/'.$path) }}"
                                    onclick="selectWarna(this, this.dataset.warna, this.dataset.image)"
                                    class="warna-btn px-4 py-2 rounded-lg text-sm font-medium text-gray-700 bg-white border hover:bg-pink-50 transition-all">
                                    {{ $warna }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedWarna" value="">
                    </div>
                @endif

                {{-- Pilih Ukuran ($ukuranArr from controller) --}}
                @if(!empty($ukuranArr) && count($ukuranArr) > 0)
                    <div>
                        <p class="text-sm font-semibold text-gray-700 mb-2">
                            Ukuran:
                            <span id="selectedUkuranLabel" class="text-pink-600 font-bold ml-1">—</span>
                        </p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($ukuranArr as $ukuran)
                                <button onclick="selectUkuran(this, '{{ $ukuran }}')"
                                        class="ukuran-btn px-4 py-2 rounded-lg text-sm text-gray-700 bg-white">
                                    {{ $ukuran }}
                                </button>
                            @endforeach
                        </div>
                        <input type="hidden" id="selectedUkuran" value="">
                    </div>
                @endif

                {{-- Deskripsi --}}
@if(!empty($produk->deskripsi))
<div class="bg-white rounded-xl p-5 border border-pink-100 shadow-sm">
    <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
        <i class="fas fa-align-left text-pink-400"></i>
        Deskripsi Produk
    </p>

    <p class="text-gray-600 leading-relaxed text-sm whitespace-pre-line break-words">
        {{ $produk->deskripsi }}
    </p>
</div>
@endif

                {{-- Action Buttons --}}
                <div class="flex flex-col gap-3 mt-2">
                    @if($produk->stok > 0)
                        @auth
                            <button type="button"
                                id="btnCart"
                                data-id="{{ $produk->id }}"
                                onclick="addToCart(this.dataset.id)"
                                class="btn-primary w-full py-4 text-white rounded-xl font-bold text-lg flex items-center justify-center gap-3 shadow-lg">
                                <i class="fas fa-shopping-cart"></i>
                                Tambah ke Keranjang
                            </button>

                            <button type="button"
                                id="btnBuy"
                                data-id="{{ $produk->id }}"
                                onclick="buyNow(this.dataset.id)"
                                class="w-full py-4 border-2 border-pink-400 text-pink-600 rounded-xl font-bold text-lg flex items-center justify-center gap-3 hover:bg-pink-50 transition">
                                <i class="fas fa-bolt"></i>
                                Beli Sekarang
                            </button>
                        @else
                            <a href="{{ route('login') }}?redirect={{ urlencode(url()->current()) }}"
                               class="btn-primary w-full py-4 text-white rounded-xl font-bold text-lg
                                      flex items-center justify-center gap-3 shadow-lg">
                                <i class="fas fa-sign-in-alt"></i>
                                Login untuk Membeli
                            </a>
                        @endauth
                    @else
                        <button disabled
                                class="w-full py-4 bg-gray-200 text-gray-500 rounded-xl font-bold text-lg
                                       flex items-center justify-center gap-3 cursor-not-allowed">
                            <i class="fas fa-times-circle"></i>
                            Stok Habis
                        </button>
                    @endif
                </div>

               {{-- Trust Badges --}}
                <div class="flex flex-wrap gap-5 pt-3 border-t border-pink-100">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-shield-alt text-pink-400 text-base"></i> Garansi 30 hari
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-truck text-pink-400 text-base"></i> Gratis ongkir
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-undo text-pink-400 text-base"></i> Mudah dikembalikan
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-lock text-pink-400 text-base"></i> Transaksi aman
                    </div>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <i class="fas fa-spa text-pink-400 text-base"></i> 100% Original
                    </div>
                </div>

                {{-- Tombol Kembali --}}
                <div class="flex justify-center bg-pink-50 rounded-xl p-4 mt-4 border border-pink-100">
                    <a href="{{ route('welcome') }}"
                    class="inline-flex items-center gap-3 text-base font-semibold text-gray-600 hover:text-pink-600 transition-colors">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- ===== PRODUK TERKAIT =====
             Controller passes $produkTerkaits (with 's')
        --}}
        @if(isset($produkTerkaits) && $produkTerkaits->count() > 0)
            <div class="mt-16">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Produk Terkait</h2>
                        <p class="text-gray-500 text-sm mt-1">Produk skincare lain dari kategori yang sama</p>
                    </div>
                    @if($produk->kategori)
                        <a href="{{ route('produk.public.kategori', $produk->kategori_id) }}"
                           class="text-pink-600 hover:text-pink-700 font-semibold flex items-center gap-1 text-sm">
                            Lihat semua <i class="fas fa-arrow-right text-xs ml-1"></i>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($produkTerkaits as $p)
                        @php
                            $fotoTerkait = null;
                            if ($p->foto) {
                                foreach (explode('|', $p->foto) as $item) {
                                    if (str_contains($item, ':')) {
                                        [, $fotoTerkait] = explode(':', $item);
                                        break;
                                    }
                                }
                            }
                        @endphp
                        <a href="{{ route('produk.public.show', $p->id) }}"
                           class="product-card bg-white rounded-2xl overflow-hidden shadow-sm block group border border-pink-100">
                            <div class="relative overflow-hidden">
                                @if($fotoTerkait && file_exists(public_path('storage/'.$fotoTerkait)))
                                    <img src="{{ asset('storage/'.$fotoTerkait) }}"
                                         alt="{{ $p->nama_produk }}"
                                         class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-48 bg-gray-100 flex items-center justify-center">
                                        <i class="fas fa-image text-gray-300 text-4xl"></i>
                                    </div>
                                @endif

                                @if($p->stok < 1)
                                    <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">Habis</span>
                                @elseif($p->stok <= 5)
                                    <span class="absolute top-2 right-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded-full">Sisa {{ $p->stok }}</span>
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="font-semibold text-gray-800 text-sm line-clamp-2 mb-2 group-hover:text-pink-600 transition">
                                    {{ $p->nama_produk }}
                                </h3>
                                <p class="text-pink-600 font-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
                                @if(($p->terjual ?? 0) > 0)
                                    <p class="text-xs text-gray-400 mt-1">
                                        <i class="fas fa-fire text-pink-300 mr-1"></i>{{ $p->terjual }} terjual
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- ===== FOOTER ===== --}}
    <footer class="bg-gray-900 text-white mt-20 py-8 text-center">
        <p class="text-gray-400 text-sm">&copy; {{ date('Y') }} {{ config('app.name', 'Glow Beauty') }}. Glow Up with Confidence.</p>
    </footer>

    {{-- ===== TOAST NOTIFICATION ===== --}}
    <div id="toast"
         class="fixed bottom-6 right-6 px-5 py-3 rounded-xl shadow-xl font-medium
                transform translate-y-20 opacity-0 transition-all duration-300 z-[9999]
                flex items-center gap-2 text-white text-sm">
        <i id="toastIcon" class="fas fa-check-circle text-base"></i>
        <span id="toastMsg">Berhasil!</span>
    </div>

    <script>
        // ===== IMAGE SWITCHER =====
        function changeImage(src, el) {
            const img = document.getElementById('mainImage');
            if (!img) return;
            img.classList.add('switching');
            setTimeout(() => {
                img.src = src;
                img.classList.remove('switching');
            }, 150);
            document.querySelectorAll('.thumbnail-img').forEach(t => t.classList.remove('active'));
            el.classList.add('active');
        }

        // ===== WARNA SELECTOR (also switches main image) =====
        function selectWarna(btn, value, imgSrc) {
            document.querySelectorAll('.warna-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('selectedWarna').value = value;
            document.getElementById('selectedWarnaLabel').textContent = value;
            // Switch image to this color
            const img = document.getElementById('mainImage');
            if (img && imgSrc) {
                img.classList.add('switching');
                setTimeout(() => { img.src = imgSrc; img.classList.remove('switching'); }, 150);
            }
        }

        // ===== UKURAN SELECTOR =====
        function selectUkuran(btn, value) {
            document.querySelectorAll('.ukuran-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('selectedUkuran').value = value;
            document.getElementById('selectedUkuranLabel').textContent = value;
        }

        // ===== TOAST =====
        function showToast(msg, success = true) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMsg').textContent = msg;
            document.getElementById('toastIcon').className = success
                ? 'fas fa-check-circle text-base'
                : 'fas fa-exclamation-circle text-base';
            toast.style.background = success ? '#22c55e' : '#ef4444';
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => toast.classList.add('translate-y-20', 'opacity-0'), 3000);
        }

        // ===== ADD TO CART =====
        function addToCart(productId) {
            const btn = document.getElementById('btnCart');
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';

            fetch('/keranjang', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ produk_id: productId, quantity: 1 })
            })
            .then(r => r.json())
            .then(data => {
                showToast(
                    data.success ? 'Produk berhasil ditambahkan ke keranjang!' : (data.message ?? 'Gagal menambahkan produk'),
                    data.success
                );
            })
            .catch(() => showToast('Terjadi kesalahan jaringan', false))
            .finally(() => { btn.disabled = false; btn.innerHTML = origHtml; });
        }

        // ===== BUY NOW =====
        function buyNow(productId) {
            const btn = document.getElementById('btnBuy');
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

            fetch('{{ route("checkout.buynow") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ produk_id: productId, quantity: 1 })
            })
            .then(r => r.json())
            .then(data => {
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    showToast(data.message ?? 'Gagal memproses pembelian', false);
                    btn.disabled = false;
                    btn.innerHTML = origHtml;
                }
            })
            .catch(() => {
                showToast('Terjadi kesalahan jaringan', false);
                btn.disabled = false;
                btn.innerHTML = origHtml;
            });
        }

        // ===== CLOSE DROPDOWN ON OUTSIDE CLICK =====
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById('dropdownMenu');
            if (dropdown && !e.target.closest('.relative')) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
</body>
</html>