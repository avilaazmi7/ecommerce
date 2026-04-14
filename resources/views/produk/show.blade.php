<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $produk->nama_produk }} - Glow Beauty</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', 'Inter', sans-serif; }

        .btn-primary { background: linear-gradient(135deg, #f472b6 0%, #ec489a 100%); transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(244, 114, 182, 0.3); }

        .color-option { transition: all 0.2s ease; border: 2px solid transparent; }
        .color-option:hover { transform: translateY(-2px); border-color: #f472b6; box-shadow: 0 4px 8px rgba(244, 114, 182, 0.2); }
        .color-option.active { border-color: #f472b6; background-color: #fef2f8; }

        .size-option { transition: all 0.2s ease; border: 2px solid #fbcfe8; background-color: white; font-weight: 500; }
        .size-option:hover { border-color: #f472b6; background-color: #fef2f8; color: #ec489a; transform: translateY(-2px); }
        .size-option.active { border-color: #f472b6; background-color: #fef2f8; color: #ec489a; }

        .thumbnail-image { transition: all 0.2s ease; border: 2px solid transparent; }
        .thumbnail-image:hover { border-color: #f472b6; transform: scale(1.05); }
        .thumbnail-image.active { border-color: #f472b6; box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.2); }

        .product-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .product-card:hover { box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04); }

        .action-btn { transition: all 0.2s ease; }
        .action-btn:hover { transform: translateY(-1px); }

        .user-info { display: block; }

        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        #[id^="komentar-singkat-"] {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            word-break: break-word;
        }

        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }

        .animate-bounce-custom {
            animation: bounce 0.5s ease-in-out infinite;
        }

        .bg-gradient-pink {
            background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%);
        }

        .border-pink-light {
            border-color: #fbcfe8;
        }

        /* Dropdown animation */
        #dropdownMenu {
            animation: fadeInDown 0.2s ease;
        }
    </style>
</head>

<body class="bg-gradient-pink min-h-screen">

    <nav class="bg-white/95 backdrop-blur-md border-b border-pink-light shadow-sm sticky top-0 z-50">
        <div class="px-6 py-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">

                {{-- LOGO --}}
                <div class="flex items-center gap-3 mb-3 md:mb-0">
                    <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-500 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-lg">✨</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-800">Glow Beauty</h1>
                        <p class="text-xs text-pink-400">Detail Produk Skincare</p>
                    </div>
                </div>

                {{-- MENU --}}
                <div class="flex flex-wrap items-center gap-1">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                        <i class="fas fa-home"></i> Dashboard
                    </a>

                    @if(auth()->user()->role === 'penjual')
                        @php
                            $pendingPesananCount = \App\Models\Pesanan::where('status', 'pending')
                                ->whereHas('detail', function($q) {
                                    $q->whereHas('produk', function($q2) { $q2->where('user_id', auth()->id()); });
                                })->count();
                            $restokCount = \App\Models\Produk::where('user_id', auth()->id())->where('stok', '<', 5)->count();
                            $unreadChatCount = 0;
                            $chats = \App\Models\Chat::where('penjual_id', auth()->id())->get();
                            foreach ($chats as $chatItem) {
                                $unreadChatCount += \App\Models\ChatMessage::where('chat_id', $chatItem->id)
                                    ->where('sender_id', $chatItem->user_id)->where('is_read', false)->count();
                            }
                        @endphp
                        <a href="{{ route('kategori.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('kategori.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-tags"></i> Kategori
                        </a>
                    @endif

                    <a href="{{ route('produk.index') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                        <i class="fas fa-box"></i> Produk
                    </a>

                    @if(auth()->user()->role === 'user')
                        @php
                            $jumlahKeranjang = \App\Models\Keranjang::where('user_id', auth()->id())->count();
                            $unreadChatCountUser = 0;
                            $chatsUser = \App\Models\Chat::where('user_id', auth()->id())->get();
                            foreach ($chatsUser as $chatItem) {
                                $unreadChatCountUser += \App\Models\ChatMessage::where('chat_id', $chatItem->id)
                                    ->where('sender_id', $chatItem->penjual_id)->where('is_read', false)->count();
                            }
                        @endphp
                        <a href="/keranjang"
                            class="relative flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->is('keranjang*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-shopping-cart"></i> Keranjang
                            @if($jumlahKeranjang > 0)
                                <span class="absolute -top-1 -right-2 bg-red-500 text-white text-[10px] px-1.5 py-0.5 rounded-full leading-none">{{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}</span>
                            @endif
                        </a>
                        <a href="{{ route('pesanan.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('pesanan.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-clipboard-list"></i> Pesanan
                        </a>
                        <a href="{{ route('chat.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('chat.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-comments"></i> Chat
                            @if($unreadChatCountUser > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center">{{ $unreadChatCountUser > 99 ? '99+' : $unreadChatCountUser }}</span>
                            @endif
                        </a>
                    @endif

                    @if(auth()->user()->role === 'penjual')
                        <a href="{{ route('pesanan.masuk.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('pesanan.masuk.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-truck"></i> Pesanan Masuk
                            @if($pendingPesananCount > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center">{{ $pendingPesananCount > 99 ? '99+' : $pendingPesananCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('restok.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('restok.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-boxes"></i> Restok
                            @if($restokCount > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center animate-pulse">{{ $restokCount > 99 ? '99+' : $restokCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('chat.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('chat.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-comments"></i> Chat
                            @if($unreadChatCount > 0)
                                <span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center animate-pulse">{{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('user.index') }}"
                            class="flex items-center gap-2 px-4 py-2 rounded-lg {{ request()->routeIs('user.*') ? 'bg-pink-100 text-pink-600' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition">
                            <i class="fas fa-users"></i> User
                        </a>
                    @endif
                </div>

                {{-- USER MENU --}}
                <div class="flex items-center gap-2 mt-3 md:mt-0">
                    {{-- 
                        PERBAIKAN UTAMA:
                        - id="userDropdown" tetap ada untuk deteksi klik di luar
                        - dropdownMenu TIDAK pakai class d-none, tapi pakai style="display:none;"
                          supaya JavaScript bisa toggle dengan style.display tanpa konflik CSS class
                    --}}
                    <div class="relative" id="userDropdown">
                        <button onclick="toggleUserDropdown(event)"
                                class="flex items-center gap-3 px-3 py-2 hover:bg-pink-50 rounded-xl transition-all duration-200 border border-transparent hover:border-pink-200 group">
                            <div class="w-9 h-9 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="user-info text-left">
                                <p class="text-sm font-medium text-gray-700 group-hover:text-pink-600">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">
                                    @if(Auth::user()->role == 'penjual') <i class="fas fa-store mr-1 text-pink-500"></i> Penjual
                                    @elseif(Auth::user()->role == 'admin') <i class="fas fa-shield-alt mr-1 text-purple-500"></i> Admin
                                    @else <i class="fas fa-user mr-1 text-pink-500"></i> Customer @endif
                                </p>
                            </div>
                            <i class="fas fa-chevron-down text-sm text-gray-400 group-hover:text-pink-600 transition-transform duration-200" id="dropdownIcon"></i>
                        </button>

                        {{-- PERBAIKAN: Hapus class d-none, gunakan style="display:none;" --}}
                        <div id="dropdownMenu"
                             style="display:none;"
                             class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-4 border-b border-gray-100">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-md">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                        <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium
                                            @if(Auth::user()->role == 'penjual') bg-pink-100 text-pink-600
                                            @elseif(Auth::user()->role == 'admin') bg-purple-100 text-purple-600
                                            @else bg-pink-100 text-pink-600 @endif">
                                            @if(Auth::user()->role == 'penjual') <i class="fas fa-store mr-1"></i> Penjual
                                            @elseif(Auth::user()->role == 'admin') <i class="fas fa-shield-alt mr-1"></i> Admin
                                            @else <i class="fas fa-user mr-1"></i> Customer @endif
                                        </span>
                                    </div>
                                </div>
                            </div>

                            @if(Auth::user()->role == 'penjual')
                                @php $toko = App\Models\Toko::where('user_id', auth()->id())->first(); @endphp
                                @if($toko)
                                    <a href="{{ route('toko.edit', $toko->id) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center group-hover:bg-pink-200"><i class="fas fa-store text-pink-600"></i></div>
                                        <div><p class="font-medium">Pengaturan Toko</p><p class="text-xs text-gray-500">Kelola informasi toko Anda</p></div>
                                    </a>
                                @else
                                    <a href="{{ route('toko.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200"><i class="fas fa-store-alt text-green-600"></i></div>
                                        <div><p class="font-medium">Buka Toko</p><p class="text-xs text-gray-500">Mulai berjualan sekarang</p></div>
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                                    <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-pink-100"><i class="fas fa-user text-gray-500 group-hover:text-pink-600"></i></div>
                                    <div><p class="font-medium">Profil Saya</p><p class="text-xs text-gray-500">Lihat dan edit profil</p></div>
                                </a>
                            @endif

                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 text-red-600 transition group">
                                        <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center group-hover:bg-red-100"><i class="fas fa-sign-out-alt text-red-500"></i></div>
                                        <div class="text-left"><p class="font-medium">Keluar</p><p class="text-xs text-red-400">Akhiri sesi</p></div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </nav>

    {{-- PHP DATA PREPARATION --}}
    @php
        $produkId  = $produk->id;
        $userRole  = auth()->user()->role;
        $stokHabis = ($produk->stok <= 0);

        $fotoWarna = [];
        $allFoto   = [];

        if (!empty($produk->foto)) {
            foreach (explode('|', $produk->foto) as $item) {
                $item = trim($item);
                if (str_contains($item, ':')) {
                    [$warna, $path] = explode(':', $item, 2);
                    $warna = trim($warna);
                    $path  = trim($path);
                    $fotoWarna[$warna][] = $path;
                    if ($path) $allFoto[] = $path;
                } elseif ($item) {
                    $allFoto[] = $item;
                }
            }
        }

        $ukuranArr = [];
        if (!empty($produk->ukuran)) {
            $sep = str_contains($produk->ukuran, '|') ? '|' : ',';
            $ukuranArr = array_filter(array_map('trim', explode($sep, $produk->ukuran)));
        }

        $fotoUtama     = count($allFoto) ? asset('storage/'.$allFoto[0]) : asset('images/no-image.png');
        $warnaDefault  = array_key_first($fotoWarna) ?? '';
        $ukuranDefault = array_values($ukuranArr)[0] ?? '';

        $sudahAdaPesanan = \App\Models\PesananDetail::where('produk_id', $produk->id)->exists();

        $ulasanList = \App\Models\Ulasan::with('user')
            ->where('produk_id', $produk->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $jumlahUlasan = $ulasanList->count();
        $rataRating   = $jumlahUlasan > 0 ? round($ulasanList->avg('bintang'), 1) : 0;

        $ulasanData = [];
        for ($i = 1; $i <= 5; $i++) {
            $ulasanData[$i] = $ulasanList->where('bintang', $i)->count();
        }
    @endphp

    <div class="p-6">

{{-- HEADER - DETAIL PRODUK --}}
<div class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 p-6 text-white shadow-xl w-full">
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
        <i class="fas fa-spa text-8xl absolute top-10 right-10"></i>
        <i class="fas fa-leaf text-7xl absolute bottom-0 right-32"></i>
        <i class="fas fa-fill-drip text-6xl absolute top-20 right-48"></i>
    </div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-16 -mb-16"></div>

    <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-6">
        <div class="flex-1">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-inner border border-white/30">
                    <i class="fas fa-spa text-white text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-white">Detail Produk Skincare</h2>
                    <p class="text-pink-100 text-sm md:text-base">Informasi lengkap produk <span class="font-semibold text-white">{{ $produk->nama_produk }}</span></p>
                </div>
            </div>
        </div>

        <div class="flex-shrink-0 flex flex-wrap items-center gap-3">
            <div class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2">
                <i class="fas fa-barcode text-pink-200"></i>
                <span class="text-pink-100">ID Produk:</span>
                <span class="font-bold text-white">{{ $produkId }}</span>
            </div>

            @if(!$stokHabis)
                <div class="bg-green-500/30 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 border border-green-400/50">
                    <i class="fas fa-check-circle text-green-200"></i>
                    <span class="text-white">Stok Tersedia</span>
                    <span class="bg-white/30 px-2 py-0.5 rounded-lg text-xs font-bold text-white">{{ $produk->stok }}</span>
                </div>
            @else
                <div class="bg-red-500/30 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-medium flex items-center gap-2 border border-red-400/50">
                    <i class="fas fa-exclamation-circle text-red-200"></i>
                    <span class="text-white">Stok Habis</span>
                </div>
            @endif
        </div>
    </div>
</div>

        {{-- PRODUCT CARD --}}
        <div class="bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden product-card">
            <div class="grid md:grid-cols-2 gap-8 p-8">

{{-- KOLOM KIRI --}}
<div>
    <div class="bg-gradient-to-br from-pink-50 to-white rounded-xl p-6 border border-pink-100 shadow-sm">
        <img id="mainImage" src="{{ $fotoUtama }}"
             class="w-full h-[420px] object-contain rounded-lg transition-all duration-300"
             alt="{{ $produk->nama_produk }}">
    </div>

    @if(count($allFoto) > 0)
        <div class="mt-4">
            <p class="text-sm font-medium text-gray-700 mb-3 flex items-center gap-2">
                <i class="fas fa-images text-pink-500"></i> Galeri Foto
            </p>
            <div class="bg-white border border-pink-100 rounded-xl p-4 shadow-sm">
                <div class="flex gap-3 flex-wrap">
                    @foreach($allFoto as $index => $f)
                        <img src="{{ asset('storage/'.$f) }}"
                            onclick="setMainImage(this.src); setActiveThumbnail(this)"
                            class="thumbnail-image w-20 h-20 object-contain p-1 border-2 rounded-lg cursor-pointer transition-all {{ $index === 0 ? 'active border-pink-500 shadow-md' : 'border-pink-200 hover:border-pink-300' }}"
                            alt="Thumbnail {{ $index+1 }}">
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if($jumlahUlasan > 0)
    <div class="mt-8 bg-white rounded-xl shadow-lg border border-pink-100 p-6">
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

        <div class="space-y-2 mb-6">
            @for($b = 5; $b >= 1; $b--)
                @php
                    $count      = $ulasanData[$b] ?? 0;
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

        @if($ulasanList->count() > 0)
            <div class="space-y-4 max-h-96 overflow-y-auto pr-2">
                @foreach($ulasanList as $ulasan)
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
                            <div class="pl-10">
                                @if(strlen($komentar) > 150)
                                    <div id="komentar-singkat-{{ $uniqueId }}"
                                        class="text-sm text-gray-600 leading-relaxed break-words"
                                        style="overflow:hidden; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; word-break:break-word;">
                                        "{{ $komentar }}"
                                    </div>
                                    <button onclick="toggleKomentar('{{ $uniqueId }}')"
                                            class="text-pink-500 hover:text-pink-700 text-xs font-medium mt-2 flex items-center gap-1 transition-colors">
                                        <span id="btn-text-{{ $uniqueId }}">Baca Selengkapnya</span>
                                        <i id="btn-icon-{{ $uniqueId }}" class="fas fa-chevron-down text-xs transition-transform duration-300"></i>
                                    </button>
                                @else
                                    <p class="text-sm text-gray-600 leading-relaxed break-words whitespace-pre-wrap">"{{ $komentar }}"</p>
                                @endif
                            </div>
                        @else
                            <p class="text-sm text-gray-400 italic pl-10">Tidak ada komentar</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
    @endif
</div>

{{-- KOLOM KANAN --}}
<div>
    @if($produk->kategori)
    <div class="mb-3">
        <span class="inline-flex items-center gap-1.5 bg-pink-100 text-pink-600 text-xs font-semibold px-3 py-1.5 rounded-full">
            <i class="fas fa-tag text-pink-500 text-[10px]"></i>
            {{ is_object($produk->kategori)
                ? ($produk->kategori->nama_kategori ?? $produk->kategori->nama ?? $produk->kategori->name ?? 'Kategori Skincare')
                : $produk->kategori }}
        </span>
    </div>
    @endif

    <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $produk->nama_produk }}</h1>

    <div class="bg-pink-50 rounded-xl p-4 mb-4 border border-pink-100">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Harga</p>
        <span class="text-3xl font-bold text-pink-500">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
    </div>

    <div class="grid grid-cols-2 gap-3 mb-5">
        <div class="bg-white rounded-xl p-4 border border-pink-100 shadow-sm">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Stok</p>
            @if(!$stokHabis)
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span>
                    <span class="text-sm font-semibold text-gray-700">{{ $produk->stok }} tersedia</span>
                </div>
            @else
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                    <span class="text-sm font-semibold text-red-600">Stok Habis</span>
                </div>
            @endif
        </div>
        <div class="bg-white rounded-xl p-4 border border-pink-100 shadow-sm">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">Berat</p>
            <span class="text-sm font-semibold text-gray-700">{{ $produk->berat ?? 0 }} gram</span>
        </div>
    </div>

    <div class="mb-5 border border-pink-100 rounded-xl bg-white overflow-hidden shadow-sm">
        <div class="flex items-center gap-2 px-4 py-2.5 border-b border-pink-100 bg-pink-50">
            <i class="fas fa-align-left text-pink-400 text-xs"></i>
            <h3 class="text-sm font-semibold text-gray-700">Deskripsi Produk</h3>
        </div>
        <div class="text-gray-600 text-sm leading-relaxed break-words px-4 py-3">
            {{ trim($produk->deskripsi) ?: 'Tidak ada deskripsi' }}
        </div>
    </div>

    @if(count($fotoWarna) > 0 && !$stokHabis)
    <div class="mb-5 mt-5">
        <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
            <i class="fas fa-palette text-pink-400 text-xs"></i>
            Warna: <span id="labelWarna" class="text-pink-500 font-semibold">{{ $warnaDefault }}</span>
        </p>
        <div class="flex gap-2 flex-wrap">
            @foreach($fotoWarna as $warna => $fotos)
                <div onclick="setWarna('{{ $warna }}', this)"
                    class="color-option px-4 py-1.5 border rounded-full cursor-pointer text-sm font-medium transition-all {{ $loop->first ? 'border-pink-500 bg-pink-50 text-pink-600' : 'border-pink-200 bg-white text-gray-600 hover:border-pink-300' }}">
                    {{ $warna }}
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if(count($ukuranArr) > 0 && !$stokHabis)
    <div class="mb-5">
        <p class="text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
            <i class="fas fa-ruler text-pink-400 text-xs"></i>
            Ukuran: <span id="labelUkuran" class="text-pink-500 font-semibold">{{ $ukuranDefault }}</span>
        </p>
        <div class="flex gap-2 flex-wrap">
            @foreach(array_values($ukuranArr) as $index => $u)
                @if($u)
                <div onclick="selectSize(this, '{{ $u }}')"
                    class="size-option px-4 py-1.5 border rounded-lg cursor-pointer text-sm font-medium transition-all {{ $index === 0 ? 'border-pink-500 bg-pink-50 text-pink-600' : 'border-pink-200 bg-white text-gray-600 hover:border-pink-300' }}">
                    {{ $u }}
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    @if(!$stokHabis && $userRole === 'user')
    <div class="bg-pink-50 rounded-xl p-5 border border-pink-200 mb-6 mt-5">
        <div class="flex items-center justify-between mb-4">
            <span class="text-sm font-medium text-gray-700 flex items-center gap-2">
                <i class="fas fa-boxes text-pink-500"></i> Ketersediaan Stok
            </span>
            <span class="text-sm font-semibold text-pink-600">{{ $produk->stok }} tersedia</span>
        </div>
        <div class="flex items-center gap-4">
            <span class="text-sm font-medium text-gray-700">Jumlah</span>
            <div class="flex items-center border-2 border-pink-200 rounded-lg overflow-hidden bg-white">
                <button type="button" onclick="kurangQty()" class="px-4 py-2.5 text-lg font-medium hover:bg-pink-50 transition-colors text-gray-600 hover:text-pink-600">
                    <i class="fas fa-minus"></i>
                </button>
                <input id="qtyInput" type="text" value="1" readonly class="w-14 text-center py-2.5 border-x-2 border-pink-100 font-medium text-gray-800">
                <button type="button" onclick="tambahQty()" class="px-4 py-2.5 text-lg font-medium hover:bg-pink-50 transition-colors text-gray-600 hover:text-pink-600">
                    <i class="fas fa-plus"></i>
                </button>
            </div>
            <span class="text-sm text-gray-500">Maks. {{ $produk->stok }}</span>
        </div>
    </div>
    @endif

    @php
        $stok = $produk->stok;
        if($stok <= 5) {
            $bgColor = 'bg-red-50 border-red-200';
            $iconColor = 'text-red-500';
            $textColor = 'text-red-600';
            $warningMessage = 'Stok menipis! Segera lakukan restok.';
            $warningIcon = 'fa-exclamation-triangle';
        } elseif($stok <= 10) {
            $bgColor = 'bg-yellow-50 border-yellow-200';
            $iconColor = 'text-yellow-500';
            $textColor = 'text-yellow-600';
            $warningMessage = 'Stok terbatas, segera lakukan restok.';
            $warningIcon = 'fa-clock';
        } else {
            $bgColor = 'bg-green-50 border-green-200';
            $iconColor = 'text-green-500';
            $textColor = 'text-green-600';
            $warningMessage = '';
            $warningIcon = '';
        }
    @endphp

    @if($userRole !== 'user')
    <div class="rounded-xl p-5 border mb-6 {{ $bgColor }}">
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium text-gray-700 flex items-center gap-2">
                <i class="fas fa-boxes {{ $iconColor }}"></i>
                Total Stok
            </span>
            <span class="text-sm font-semibold {{ $textColor }}">
                {{ $stok }} tersedia
            </span>
        </div>
        @if($warningMessage)
            <div class="mt-2 text-xs {{ $iconColor }} flex items-center gap-1">
                <i class="fas {{ $warningIcon }}"></i>
                <span>{{ $warningMessage }}</span>
            </div>
        @endif
    </div>
    @endif

    <div class="grid grid-cols-2 gap-4 mt-6">
        @if($userRole === 'user')
            @if(!$stokHabis)
            <form action="{{ route('keranjang.store') }}" method="POST" class="w-full" id="cartForm">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produkId }}">
                <input type="hidden" name="jumlah" id="cartQty" value="1">
                <input type="hidden" name="warna" id="inputWarna" value="{{ $warnaDefault }}">
                <input type="hidden" name="ukuran" id="inputUkuran" value="{{ $ukuranDefault }}">
                <button type="submit" id="btnCart"
                        class="w-full border-2 border-pink-300 text-gray-600 bg-white py-3.5 rounded-xl font-semibold flex items-center justify-center gap-2 hover:border-pink-400 hover:bg-pink-50 transition-all action-btn">
                    <span class="normal-state flex items-center gap-2"><i class="fas fa-shopping-cart"></i> Masukkan Keranjang</span>
                    <span class="loading-state" style="display:none;" class="flex items-center gap-2"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>
                </button>
            </form>
            <form action="{{ route('checkout.buynow') }}" method="POST" class="w-full" id="buyForm">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $produkId }}">
                <input type="hidden" name="qty" id="buyQty" value="1">
                <input type="hidden" name="warna" id="buyWarna" value="{{ $warnaDefault }}">
                <input type="hidden" name="ukuran" id="buyUkuran" value="{{ $ukuranDefault }}">
                <button type="submit" id="btnBuy"
                        class="w-full bg-gradient-to-r from-pink-400 to-pink-500 text-white py-3.5 rounded-xl font-semibold flex items-center justify-center gap-2 hover:from-pink-500 hover:to-pink-600 transition-all shadow-md action-btn">
                    <span class="normal-state flex items-center gap-2"><i class="fas fa-bolt"></i> Beli Sekarang</span>
                    <span class="loading-state" style="display:none;" class="flex items-center gap-2"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>
                </button>
            </form>
            @else
            <div class="col-span-2 bg-red-50 rounded-xl p-6 border border-red-200 text-center">
                <div class="flex flex-col items-center gap-3">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle text-red-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-red-700">Stok Habis</h3>
                    <p class="text-red-600 text-sm">Maaf, stok produk skincare ini sedang habis.</p>
                </div>
            </div>
            @endif
        @endif
    </div>

        {{-- BOTTOM ACTIONS --}}
        <div class="flex items-center justify-center mt-6 pt-5 border-t border-pink-100">
            <div class="flex gap-4">
                <a href="{{ route('produk.index') }}"
                class="inline-flex items-center gap-2 px-6 py-3 bg-pink-500 hover:bg-pink-600 text-white rounded-xl font-semibold transition-all shadow-md hover:shadow-lg transform hover:scale-105 duration-200">
                    <i class="fas fa-arrow-left text-sm"></i>
                    <span>Kembali Ke Produk</span>
                </a>
            </div>
        </div>
</div>

    <div id="dataFoto" data-foto='@json($fotoWarna)' style="display:none;"></div>

<script>
    // ====================== HELPER ======================
    function escapeHtml(str) {
        const div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // ====================== DROPDOWN ======================
    // PERBAIKAN: Tidak perlu lagi set display:none di DOMContentLoaded
    // karena sudah di-set lewat style="display:none;" langsung di HTML.
    // Ini menghilangkan konflik antara class d-none dan style.display.

    function toggleUserDropdown(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const dropdown = document.getElementById('dropdownMenu');
        const icon = document.getElementById('dropdownIcon');
        if (!dropdown) return;

        const isVisible = dropdown.style.display === 'block';

        // Tutup notif jika ada
        const notifDropdown = document.getElementById('notifDropdown');
        if (notifDropdown) notifDropdown.style.display = 'none';

        if (isVisible) {
            dropdown.style.display = 'none';
            if (icon) icon.style.transform = 'rotate(0deg)';
        } else {
            dropdown.style.display = 'block';
            if (icon) icon.style.transform = 'rotate(180deg)';
        }
    }

    function toggleNotif(event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        const dropdown = document.getElementById('notifDropdown');
        if (!dropdown) return;

        const isVisible = dropdown.style.display === 'block';

        // Tutup user dropdown
        const userDropdown = document.getElementById('dropdownMenu');
        const userIcon = document.getElementById('dropdownIcon');
        if (userDropdown) userDropdown.style.display = 'none';
        if (userIcon) userIcon.style.transform = 'rotate(0deg)';

        if (isVisible) {
            dropdown.style.display = 'none';
        } else {
            dropdown.style.display = 'block';
            loadNotifikasi();
        }
    }

    // Klik di luar dropdown → tutup
    document.addEventListener('click', function(event) {
        const userDropdownWrap = document.getElementById('userDropdown');
        const notifWrapper = document.getElementById('notifWrapper');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const notifDropdown = document.getElementById('notifDropdown');
        const dropdownIcon = document.getElementById('dropdownIcon');

        if (userDropdownWrap && !userDropdownWrap.contains(event.target)) {
            if (dropdownMenu) dropdownMenu.style.display = 'none';
            if (dropdownIcon) dropdownIcon.style.transform = 'rotate(0deg)';
        }
        if (notifWrapper && !notifWrapper.contains(event.target)) {
            if (notifDropdown) notifDropdown.style.display = 'none';
        }
    });

    // Cegah klik di dalam dropdown menutup dropdown
    document.getElementById('dropdownMenu')?.addEventListener('click', function(e) {
        e.stopPropagation();
    });
    document.getElementById('notifDropdown')?.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // ====================== NOTIFIKASI ======================
    async function loadNotifikasi() {
        try {
            const res = await fetch('{{ route("restok.list") }}');
            const data = await res.json();
            const list = document.getElementById('notifList');
            const badge = document.getElementById('notifBadge');
            if (!list || !badge) return;

            if (data.length === 0) {
                list.innerHTML = `
                    <div class="px-4 py-8 text-center">
                        <div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-check text-green-500"></i>
                        </div>
                        <p class="text-gray-500 text-sm">Stok semua produk aman</p>
                    </div>`;
                badge.style.display = 'none';
            } else {
                badge.style.display = 'flex';
                badge.textContent = data.length > 99 ? '99+' : data.length;
                list.innerHTML = data.map(p => `
                    <a href="{{ route('restok.index') }}" class="flex items-center gap-3 px-4 py-4 hover:bg-pink-50 border-b border-gray-50 transition">
                        <div class="w-10 h-10 ${p.stok === 0 ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-600'} rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas ${p.stok === 0 ? 'fa-times-circle' : 'fa-exclamation-triangle'} text-sm"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold text-gray-800 truncate">${escapeHtml(p.nama_produk)}</p>
                            <p class="text-xs ${p.stok === 0 ? 'text-red-500 font-bold' : 'text-amber-600'}">
                                ${p.stok === 0 ? '⚠️ Stok Habis!' : '📦 Tersisa ' + p.stok + ' unit'}
                            </p>
                        </div>
                    </a>`).join('');
            }
        } catch(e) {
            const list = document.getElementById('notifList');
            if (list) list.innerHTML = `<div class="px-4 py-8 text-center"><i class="fas fa-exclamation-circle text-red-400 text-2xl mb-2 block"></i><p class="text-gray-500 text-sm">Gagal memuat notifikasi</p></div>`;
        }
    }

    // ========== FUNGSI DETAIL PRODUK ==========
    const fotoWarnaData = JSON.parse(document.getElementById('dataFoto')?.dataset?.foto || '{}');
    const maxStok = {{ $produk->stok ?? 0 }};

    const mainImage   = document.getElementById('mainImage');
    const qtyInput    = document.getElementById('qtyInput');
    const cartQty     = document.getElementById('cartQty');
    const buyQty      = document.getElementById('buyQty');
    const inputWarna  = document.getElementById('inputWarna');
    const buyWarna    = document.getElementById('buyWarna');
    const inputUkuran = document.getElementById('inputUkuran');
    const buyUkuran   = document.getElementById('buyUkuran');

    function setMainImage(src) {
        if (mainImage) mainImage.src = src;
    }

    function setActiveThumbnail(el) {
        document.querySelectorAll('.thumbnail-image').forEach(t => {
            t.classList.remove('active', 'border-pink-500');
            t.classList.add('border-pink-200');
        });
        el.classList.add('active', 'border-pink-500');
        el.classList.remove('border-pink-200');
    }

    function setWarna(warna, el) {
        const labelWarna = document.getElementById('labelWarna');
        if (labelWarna) labelWarna.textContent = warna;
        document.querySelectorAll('.color-option').forEach(e => {
            e.classList.remove('active', 'border-pink-500', 'bg-pink-50', 'text-pink-600');
            e.classList.add('border-pink-200', 'bg-white', 'text-gray-600');
        });
        el.classList.add('active', 'border-pink-500', 'bg-pink-50', 'text-pink-600');
        el.classList.remove('border-pink-200', 'bg-white', 'text-gray-600');
        if (inputWarna) inputWarna.value = warna;
        if (buyWarna)   buyWarna.value   = warna;
        if (fotoWarnaData[warna]?.length > 0) setMainImage('/storage/' + fotoWarnaData[warna][0]);
    }

    function selectSize(el, size) {
        const labelUkuran = document.getElementById('labelUkuran');
        if (labelUkuran) labelUkuran.textContent = size;
        document.querySelectorAll('.size-option').forEach(e => {
            e.classList.remove('active', 'border-pink-500', 'bg-pink-50', 'text-pink-600');
            e.classList.add('border-pink-200', 'bg-white', 'text-gray-600');
        });
        el.classList.add('active', 'border-pink-500', 'bg-pink-50', 'text-pink-600');
        el.classList.remove('border-pink-200', 'bg-white', 'text-gray-600');
        if (inputUkuran) inputUkuran.value = size;
        if (buyUkuran)   buyUkuran.value   = size;
    }

    function updateQuantity(qty) {
        if (qtyInput) qtyInput.value = qty;
        if (cartQty)  cartQty.value  = qty;
        if (buyQty)   buyQty.value   = qty;
    }

    function tambahQty() {
        if (!qtyInput) return;
        const val = parseInt(qtyInput.value);
        if (val < maxStok) updateQuantity(val + 1);
    }

    function kurangQty() {
        if (!qtyInput) return;
        const val = parseInt(qtyInput.value);
        if (val > 1) updateQuantity(val - 1);
    }

    ['cartForm', 'buyForm'].forEach(id => {
        document.getElementById(id)?.addEventListener('submit', function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                const normal  = btn.querySelector('.normal-state');
                const loading = btn.querySelector('.loading-state');
                if (normal)  normal.style.display  = 'none';
                if (loading) loading.style.display = 'flex';
                btn.disabled = true;
            }
        });
    });

    function toggleKomentar(id) {
        const el      = document.getElementById(`komentar-singkat-${id}`);
        const btnText = document.getElementById(`btn-text-${id}`);
        const btnIcon = document.getElementById(`btn-icon-${id}`);
        if (!el || !btnText || !btnIcon) return;

        const isExpanded = el.dataset.expanded === 'true';
        if (isExpanded) {
            el.style.cssText = 'overflow:hidden; display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; word-break:break-word;';
            el.dataset.expanded = 'false';
            btnText.textContent = 'Baca Selengkapnya';
            btnIcon.style.transform = 'rotate(0deg)';
        } else {
            el.style.cssText = 'overflow:visible; display:block; word-break:break-word;';
            el.dataset.expanded = 'true';
            btnText.textContent = 'Sembunyikan';
            btnIcon.style.transform = 'rotate(180deg)';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        @if(isset($stokHabis) && !$stokHabis)
            const firstWarna = document.querySelector('.color-option');
            if (firstWarna) {
                const match = firstWarna.getAttribute('onclick')?.match(/'([^']+)'/);
                if (match) setWarna(match[1], firstWarna);
            }
            const firstUkuran = document.querySelector('.size-option');
            if (firstUkuran) {
                const match = firstUkuran.getAttribute('onclick')?.match(/selectSize\(this,\s*'([^']+)'\)/);
                if (match) selectSize(firstUkuran, match[1]);
            }
        @endif
    });
</script>

</body>
</html>