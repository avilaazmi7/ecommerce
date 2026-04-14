<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Glow Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { font-family: 'Poppins', 'Inter', sans-serif; }
        .stat-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .stat-card:hover { transform: translateY(-6px); box-shadow: 0 20px 30px -10px rgba(244, 114, 182, 0.2); }
        .chart-container { position: relative; height: 260px; width: 100%; }
        .notification-badge { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
        .capitalize { text-transform: capitalize; }
        .product-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .product-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px -10px rgba(244, 114, 182, 0.2); }
        .product-card:hover .product-img { transform: scale(1.08); }
        .product-img { transition: transform 0.5s ease; }
        .product-card:hover .card-actions-overlay { opacity: 1; }
        .card-actions-overlay { opacity: 0; transition: opacity 0.25s ease; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #c1c1c1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #a8a8a8; }
        .komentar-truncate { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; word-break: break-word; }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-2px); } 75% { transform: translateX(2px); } }
        .animate-shake { animation: shake 0.5s ease-in-out infinite; }
        @keyframes ring { 0% { transform: rotate(0); } 25% { transform: rotate(15deg); } 75% { transform: rotate(-15deg); } 100% { transform: rotate(0); } }
        .animate-ring { animation: ring 0.5s ease-in-out infinite; transform-origin: top center; }
        .bg-gradient-pink { background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%); }
        .btn-pink { background: linear-gradient(135deg, #f472b6 0%, #ec489a 100%); transition: all 0.3s ease; }
        .btn-pink:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(244, 114, 182, 0.35); }
        .border-pink-light { border-color: #fbcfe8; }
        .shadow-pink { box-shadow: 0 4px 14px 0 rgba(244, 114, 182, 0.15); }

        /* Dropdown animation */
        #dropdownMenu:not(.hidden) {
            animation: fadeInDown 0.15s ease;
        }
    </style>
</head>
<body class="bg-gradient-pink min-h-screen">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white/95 backdrop-blur-md shadow-lg sticky top-0 z-50 border-b border-pink-light w-full">
    <div class="px-4 sm:px-6 lg:px-8 py-3 flex flex-nowrap justify-between items-center w-full gap-2">

        {{-- ===== LOGO ===== --}}
        <div class="flex items-center gap-3 flex-shrink-0">
            <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-500 rounded-xl flex items-center justify-center shadow-md">
                <span class="text-white font-bold text-xl">✨</span>
            </div>
            <div>
                <h1 class="font-bold text-gray-800 leading-tight">Glow Beauty</h1>
                <p class="text-xs text-pink-400">Manajemen Dashboard</p>
            </div>
        </div>

        {{-- ===== MENU NAVIGASI ===== --}}
        <div class="hidden md:flex items-center gap-1 flex-1 justify-center">
            <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-lg bg-pink-500 text-white font-semibold hover:bg-pink-600 transition shadow-sm text-sm">
                <i class="fas fa-home mr-1"></i>Dashboard
            </a>
            @auth
            @if(auth()->user()->role === 'penjual')
                @php
                    $pendingPesananCount = \App\Models\Pesanan::where('status', 'pending')->whereHas('detail', function($q) { $q->whereHas('produk', function($q2) { $q2->where('user_id', auth()->user()->getAttribute('ID')); }); })->count();
                    $restokCount = \App\Models\Produk::where('user_id', auth()->id())->where('stok', '<', 5)->count();
                    $unreadChatCount = 0;
                    $chats = \App\Models\Chat::where('penjual_id', auth()->id())->get();
                    foreach ($chats as $chatItem) { $unreadChatCount += \App\Models\ChatMessage::where('chat_id', $chatItem->id)->where('sender_id', $chatItem->user_id)->where('is_read', false)->count(); }
                @endphp
                <a href="{{ route('kategori.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('kategori.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-tags mr-1"></i>Kategori
                </a>
                <a href="{{ route('produk.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-store"></i>Produk
                </a>
                <a href="{{ route('pesanan.masuk.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('pesanan.masuk.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-truck"></i>Pesanan
                    @if($pendingPesananCount > 0)<span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center notification-badge">{{ $pendingPesananCount > 99 ? '99+' : $pendingPesananCount }}</span>@endif
                </a>
                <a href="{{ route('restok.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('restok.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-boxes"></i>Restok
                    @if($restokCount > 0)<span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center notification-badge animate-pulse">{{ $restokCount > 99 ? '99+' : $restokCount }}</span>@endif
                </a>
                <a href="{{ route('chat.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('chat.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-comments"></i>Chat
                    @if($unreadChatCount > 0)<span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center notification-badge animate-pulse">{{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}</span>@endif
                </a>
                <a href="{{ route('user.index') }}" class="px-3 py-2 rounded-lg {{ request()->routeIs('user.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-users mr-1"></i>User
                </a>
            @endif
            @if(auth()->user()->role === 'user')
                @php
                    $jumlahKeranjang = \App\Models\Keranjang::where('user_id', auth()->id())->count();
                    $unreadChatCountUser = 0;
                    $chatsUser = \App\Models\Chat::where('user_id', auth()->id())->get();
                    foreach ($chatsUser as $chatItem) { $unreadChatCountUser += \App\Models\ChatMessage::where('chat_id', $chatItem->id)->where('sender_id', $chatItem->penjual_id)->where('is_read', false)->count(); }
                @endphp
                <a href="{{ route('produk.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('produk.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm"><i class="fas fa-store"></i> Produk</a>
                <a href="{{ route('keranjang.index') }}" class="relative flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('keranjang.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-shopping-cart"></i>Keranjang
                    @if($jumlahKeranjang > 0)<span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-semibold min-w-[18px] h-[18px] flex items-center justify-center px-1 rounded-full shadow notification-badge">{{ $jumlahKeranjang > 99 ? '99+' : $jumlahKeranjang }}</span>@endif
                </a>
                <a href="{{ route('pesanan.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('pesanan.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm"><i class="fas fa-clipboard-list"></i> Pesanan</a>
                <a href="{{ route('chat.index') }}" class="flex items-center gap-1 px-3 py-2 rounded-lg {{ request()->routeIs('chat.*') ? 'bg-pink-500 text-white shadow' : 'text-gray-600 hover:bg-pink-50 hover:text-pink-600' }} transition text-sm">
                    <i class="fas fa-comments"></i> Chat
                    @if($unreadChatCountUser > 0)<span class="bg-red-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full min-w-[18px] text-center notification-badge">{{ $unreadChatCountUser > 99 ? '99+' : $unreadChatCountUser }}</span>@endif
                </a>
            @endif
            @endauth
        </div>{{-- ===== END MENU NAVIGASI ===== --}}

        {{-- ===== PROFIL DROPDOWN ===== --}}
        <div class="flex-shrink-0 relative" id="userDropdown">
            <button
                type="button"
                onclick="toggleUserDropdown(event)"
                class="flex items-center gap-2 px-3 py-2 hover:bg-pink-50 rounded-xl transition-all duration-200 border border-transparent hover:border-pink-200 group cursor-pointer select-none"
            >
                <div class="w-9 h-9 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold shadow-md flex-shrink-0">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="hidden md:block text-left">
                    <p class="text-sm font-medium text-gray-700 group-hover:text-pink-600 whitespace-nowrap">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-500">
                        @if(Auth::user()->role == 'penjual') <i class="fas fa-store mr-1 text-pink-500"></i>Penjual
                        @elseif(Auth::user()->role == 'admin') <i class="fas fa-shield-alt mr-1 text-purple-500"></i>Admin
                        @else <i class="fas fa-user mr-1 text-pink-500"></i>Customer @endif
                    </p>
                </div>
                <i class="fas fa-chevron-down text-xs text-gray-400 group-hover:text-pink-600 transition-transform duration-200 flex-shrink-0" id="dropdownIcon"></i>
            </button>

            {{-- DROPDOWN MENU --}}
            <div
                id="dropdownMenu"
                class="hidden absolute right-0 top-full mt-2 w-64 bg-white rounded-xl shadow-2xl border border-gray-100 py-2"
                style="z-index: 99999;"
            >
                {{-- Info User --}}
                <div class="px-4 py-4 border-b border-gray-100">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xl shadow-md flex-shrink-0">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-semibold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-500 truncate">{{ Auth::user()->email }}</p>
                            <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-xs font-medium
                                @if(Auth::user()->role == 'penjual') bg-pink-100 text-pink-600
                                @elseif(Auth::user()->role == 'admin') bg-purple-100 text-purple-600
                                @else bg-pink-100 text-pink-600 @endif">
                                @if(Auth::user()->role == 'penjual') <i class="fas fa-store mr-1"></i>Penjual
                                @elseif(Auth::user()->role == 'admin') <i class="fas fa-shield-alt mr-1"></i>Admin
                                @else <i class="fas fa-user mr-1"></i>Customer @endif
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Menu Items --}}
                @if(Auth::user()->role == 'penjual')
                    @php $toko = App\Models\Toko::where('user_id', auth()->id())->first(); @endphp
                    @if($toko)
                        <a href="{{ route('toko.edit', $toko->id) }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                            <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center group-hover:bg-pink-200 flex-shrink-0"><i class="fas fa-store text-pink-600"></i></div>
                            <div><p class="font-medium text-sm">Pengaturan Toko</p><p class="text-xs text-gray-500">Kelola informasi toko Anda</p></div>
                        </a>
                    @else
                        <a href="{{ route('toko.create') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 flex-shrink-0"><i class="fas fa-store-alt text-green-600"></i></div>
                            <div><p class="font-medium text-sm">Buka Toko</p><p class="text-xs text-gray-500">Mulai berjualan sekarang</p></div>
                        </a>
                    @endif
                @else
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                        <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-pink-100 flex-shrink-0"><i class="fas fa-user text-gray-500 group-hover:text-pink-600"></i></div>
                        <div><p class="font-medium text-sm">Profil Saya</p><p class="text-xs text-gray-500">Lihat dan edit profil</p></div>
                    </a>
                @endif

                <div class="border-t border-gray-100 mt-1 pt-1">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 text-red-600 transition group">
                            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center group-hover:bg-red-100 flex-shrink-0"><i class="fas fa-sign-out-alt text-red-500"></i></div>
                            <div class="text-left"><p class="font-medium text-sm">Keluar</p><p class="text-xs text-red-400">Akhiri sesi</p></div>
                        </button>
                    </form>
                </div>
            </div>{{-- END DROPDOWN MENU --}}
        </div>{{-- END PROFIL DROPDOWN --}}

    </div>
</nav>
{{-- ================= END NAVBAR ================= --}}

<!-- ================= CONTENT ================= -->
<div class="w-full px-4 sm:px-6 lg:px-8 py-6">

    <!-- WELCOME BANNER -->
    <div class="relative bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 rounded-2xl shadow-lg mb-8 overflow-hidden w-full">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-16 -mb-16"></div>
        <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
            <i class="fas fa-spa text-8xl absolute top-5 right-5"></i>
            <i class="fas fa-leaf text-7xl absolute bottom-10 right-32"></i>
            <i class="fas fa-smile text-6xl absolute top-32 right-48"></i>
        </div>
        <div class="relative p-8 pb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-14 h-14 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center border border-white/30 flex-shrink-0">
                            <span class="text-white font-extrabold text-2xl leading-none">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-white">Selamat datang kembali, {{ auth()->user()->name }}! 👋</h2>
                        </div>
                    </div>
                    <p class="text-pink-100 text-sm ml-[68px]">Semoga harimu menyenangkan dan penuh kebahagiaan ✨</p>
                </div>
                <div class="flex-shrink-0 flex items-center gap-2">
                    @if(auth()->user()->role === 'penjual')
                    <button onclick="openCetakPdfModal()" class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-semibold inline-flex items-center gap-2 border border-white/30 hover:bg-white/30 transition-all cursor-pointer">
                        <i class="fas fa-file-pdf text-white"></i>
                        <span class="text-white">Cetak PDF</span>
                    </button>
                    @endif
                    <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-xl text-sm font-semibold inline-flex items-center gap-2 border border-white/30">
                        <i class="fas {{ auth()->user()->role === 'admin' ? 'fa-crown' : (auth()->user()->role === 'penjual' ? 'fa-store' : 'fa-user') }} text-white"></i>
                        <span class="text-white capitalize">{{ ucfirst(auth()->user()->role) }}</span>
                    </span>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-calendar-alt text-white text-base"></i></div>
                        <p class="text-white font-bold text-base">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-clock text-white text-base"></i></div>
                        <div>
                            <p class="text-pink-100 text-xs uppercase tracking-wider">Waktu Sekarang</p>
                            <div class="flex items-baseline gap-1">
                                <span id="clock-hm" class="text-white font-bold text-xl tabular-nums">--:--</span>
                                <span id="clock-s" class="text-pink-200 font-semibold text-base tabular-nums">:--</span>
                                <span class="text-pink-100 text-sm ml-1">WIB</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 bg-white/20 px-4 py-2 rounded-xl">
                        <i class="fas fa-map-marker-alt text-white text-sm"></i>
                        <span class="text-white text-sm font-medium">Jakarta, Indonesia</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let lastHM = '', lastS = '';
            function updateClock() {
                const now = new Date();
                const hm = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
                const sec = String(now.getSeconds()).padStart(2, '0');
                const elHM = document.getElementById('clock-hm');
                const elS = document.getElementById('clock-s');
                if (elHM && hm !== lastHM) { elHM.textContent = hm; lastHM = hm; }
                if (elS && sec !== lastS) { elS.textContent = ':' + sec; lastS = sec; }
            }
            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>

    {{-- ================================================================ --}}
    {{-- ====================== STATISTIK PENJUAL ======================= --}}
    {{-- ================================================================ --}}
    @if(auth()->user()->role === 'penjual')

        {{-- ROW 1: 4 CARD STAT UTAMA --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6 items-start">
            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-pink-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Total User</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalUsers ?? 0 }}</h3>
                        <p class="text-xs text-pink-600 mt-2"><i class="fas fa-users mr-1"></i>Terdaftar</p>
                    </div>
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-users text-pink-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-green-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Total Kategori</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalKategori ?? 0 }}</h3>
                        <p class="text-xs text-green-600 mt-2"><i class="fas fa-check-circle mr-1"></i>Aktif semua</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-tags text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-purple-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Total Produk</p>
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalProduk ?? 0 }}</h3>
                        @php
                            $uid0 = auth()->user()->getAttribute('ID');
                            $produkTersedia = \App\Models\Produk::where('user_id', $uid0)->where('stok', '>', 0)->count();
                            $produkHabis = \App\Models\Produk::where('user_id', $uid0)->where('stok', 0)->count();
                        @endphp
                        <p class="text-xs text-purple-600 mt-2"><i class="fas fa-box mr-1"></i>{{ $produkTersedia }} tersedia, {{ $produkHabis }} habis</p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-fill-drip text-purple-600 text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-blue-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Total Stok Produk</p>
                        @php
                            $uidStokA = auth()->user()->getAttribute('ID');
                            $totalStok = \App\Models\Produk::where('user_id', $uidStokA)->sum('stok');
                            $totalProdukCount = \App\Models\Produk::where('user_id', $uidStokA)->count();
                            $rataStok = $totalProdukCount > 0 ? round($totalStok / $totalProdukCount, 1) : 0;
                        @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ number_format($totalStok) }}</h3>
                        <p class="text-xs text-blue-600 mt-2"><i class="fas fa-cubes mr-1"></i>Total unit tersedia</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fas fa-cubes text-blue-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- ROW 2: DUA CHART --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 items-stretch">
            <div class="bg-white p-6 rounded-2xl shadow-lg border-l-4 border-yellow-500 flex flex-col h-full">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Analisis Pendapatan</p>
                        <h3 class="text-lg font-bold text-gray-800">Perbandingan Pendapatan Harian</h3>
                    </div>
                    <div class="flex space-x-3">
                        <div class="flex items-center"><span class="w-3 h-3 bg-yellow-500 rounded-full mr-1"></span><span class="text-xs text-gray-600">{{ Carbon\Carbon::now()->translatedFormat('F Y') }}</span></div>
                        <div class="flex items-center"><span class="w-3 h-3 bg-gray-400 rounded-full mr-1"></span><span class="text-xs text-gray-600">{{ Carbon\Carbon::now()->subMonth()->translatedFormat('F Y') }}</span></div>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3 mb-5">
                    <div class="bg-yellow-50 p-3 rounded-xl text-center">
                        <span class="text-[11px] text-gray-500 block">Bulan Ini</span>
                        <span class="text-base font-bold text-gray-800">Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="bg-gray-50 p-3 rounded-xl text-center">
                        <span class="text-[11px] text-gray-500 block">Bulan Lalu</span>
                        <span class="text-base font-bold text-gray-800">Rp {{ number_format($pendapatanBulanLalu ?? 0, 0, ',', '.') }}</span>
                    </div>
                    @php
                        $selisih = ($pendapatanBulanIni ?? 0) - ($pendapatanBulanLalu ?? 0);
                        $persentase = ($pendapatanBulanLalu ?? 0) > 0 ? ($selisih / ($pendapatanBulanLalu ?? 0)) * 100 : 0;
                    @endphp
                    <div class="{{ $selisih >= 0 ? 'bg-green-50' : 'bg-red-50' }} p-3 rounded-xl text-center">
                        <span class="text-[11px] text-gray-500 block">Selisih</span>
                        <span class="text-base font-bold {{ $selisih >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $selisih >= 0 ? '+' : '-' }}Rp {{ number_format(abs($selisih), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div style="position: relative; height: 380px; width: 100%;">
                    <canvas id="pendapatanChart"></canvas>
                </div>
                <div class="mt-1 text-[10px] text-gray-400 text-right">* Klik pada batang untuk detail</div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-lg flex flex-col h-full">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Statistik Pesanan Bulan {{ Carbon\Carbon::now()->translatedFormat('F Y') }}</h3>
                        <p class="text-sm text-gray-500">Grafik pesanan masuk per hari</p>
                    </div>
                </div>
                <div style="position: relative; flex: 1; min-height: 420px; width: 100%;">
                    <canvas id="pesananChart" style="width: 100%; height: 100%;"></canvas>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                @php
                    $pendapatanLabels = [];
                    $pendapatanBulanIniData = [];
                    $pendapatanBulanLaluData = [];
                    if(isset($pendapatanHarianBulanIni) && is_array($pendapatanHarianBulanIni)) {
                        foreach($pendapatanHarianBulanIni as $index => $item) {
                            $pendapatanLabels[] = $item['hari_nama'] . ' ' . $item['hari'];
                            $pendapatanBulanIniData[] = $item['pendapatan'];
                            $pendapatanBulanLaluData[] = isset($pendapatanHarianBulanLalu[$index]) ? $pendapatanHarianBulanLalu[$index]['pendapatan'] : 0;
                        }
                    }
                @endphp
                const pendapatanLabels = @json($pendapatanLabels);
                const pendapatanBulanIniData = @json($pendapatanBulanIniData);
                const pendapatanBulanLaluData = @json($pendapatanBulanLaluData);
                const pendapatanCtx = document.getElementById('pendapatanChart');
                if(pendapatanCtx) {
                    new Chart(pendapatanCtx, {
                        type: 'bar',
                        data: {
                            labels: pendapatanLabels,
                            datasets: [
                                { label: 'Bulan Ini', data: pendapatanBulanIniData, backgroundColor: 'rgba(244, 114, 182, 0.7)', borderColor: '#f472b6', borderWidth: 1, borderRadius: 6, barPercentage: 0.65, categoryPercentage: 0.8 },
                                { label: 'Bulan Lalu', data: pendapatanBulanLaluData, backgroundColor: 'rgba(156, 163, 175, 0.6)', borderColor: '#9ca3af', borderWidth: 1, borderRadius: 6, barPercentage: 0.65, categoryPercentage: 0.8 }
                            ]
                        },
                        options: {
                            responsive: true, maintainAspectRatio: false,
                            plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', titleColor: '#f3f4f6', bodyColor: '#d1d5db', borderColor: '#374151', borderWidth: 1, padding: 10, callbacks: { label: function(context) { return context.dataset.label + ': Rp ' + context.raw.toLocaleString('id-ID'); } } } },
                            scales: { y: { beginAtZero: true, grid: { color: '#e5e7eb' }, ticks: { callback: function(value) { if (value >= 1000000) return 'Rp ' + (value/1000000).toFixed(1)+'jt'; if (value >= 1000) return 'Rp ' + (value/1000).toFixed(0)+'rb'; return 'Rp '+value; }, color: '#6b7280' } }, x: { grid: { display: false }, ticks: { maxRotation: 45, minRotation: 45, color: '#6b7280', font: { size: 10 } } } },
                            onClick: (event, elements) => {
                                if (elements.length > 0) {
                                    const index = elements[0].index;
                                    @php
                                        $tanggalData = []; $hariData = []; $hariNamaData = []; $isWeekendData = [];
                                        if(isset($pendapatanHarianBulanIni) && is_array($pendapatanHarianBulanIni)) {
                                            foreach($pendapatanHarianBulanIni as $item) {
                                                $tanggalData[] = $item['tanggal']; $hariData[] = $item['hari']; $hariNamaData[] = $item['hari_nama'];
                                                $isWeekendData[] = ($item['hari_nama'] == 'Sab' || $item['hari_nama'] == 'Min');
                                            }
                                        }
                                    @endphp
                                    showPendapatanDetail({ tanggal: @json($tanggalData)[index], hari: @json($hariData)[index], hari_nama: @json($hariNamaData)[index], pendapatan_ini: pendapatanBulanIniData[index], pendapatan_lalu: pendapatanBulanLaluData[index] || 0, is_weekend: @json($isWeekendData)[index] });
                                }
                            }
                        }
                    });
                }
                const pesananCtx = document.getElementById('pesananChart');
                if(pesananCtx) {
                    const chartData = @json($chartData ?? ['bulan' => [], 'jumlah' => []]);
                    const maxJumlah = Math.max(...chartData.jumlah, 0);
                    const stepSize = maxJumlah <= 5 ? 1 : Math.ceil(maxJumlah / 5);
                    new Chart(pesananCtx, {
                        type: 'line',
                        data: { labels: chartData.bulan, datasets: [{ label: 'Jumlah Pesanan', data: chartData.jumlah, borderColor: '#f472b6', backgroundColor: 'rgba(244,114,182,0.05)', borderWidth: 2.5, pointBackgroundColor: '#f472b6', pointBorderColor: '#fff', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 6, tension: 0.3, fill: true }] },
                        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { backgroundColor: '#1f2937', titleColor: '#f3f4f6', bodyColor: '#d1d5db', borderColor: '#374151', borderWidth: 1, padding: 8, displayColors: false, callbacks: { label: (c) => `📦 Pesanan: ${c.raw}` } } }, scales: { y: { beginAtZero: true, min: 0, max: maxJumlah + (maxJumlah > 0 ? Math.ceil(maxJumlah * 0.2) : 1), grid: { color: '#e5e7eb' }, ticks: { stepSize: stepSize, color: '#6b7280', font: { size: 10 } }, title: { display: true, text: '📊 Jumlah Pesanan', color: '#6b7280', font: { size: 10 } } }, x: { grid: { display: false }, ticks: { maxRotation: 35, minRotation: 35, color: '#6b7280', font: { size: 9 }, autoSkip: true, maxTicksLimit: 12 }, title: { display: true, text: '📅 Tanggal', color: '#6b7280', font: { size: 10 } } } } }
                    });
                }
            });
        </script>

        {{-- ROW 3: Total Produk Terjual + Info Toko --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 items-start">
            <div class="bg-white rounded-2xl shadow-md stat-card border-l-4 border-green-500 group self-start">
                <div class="px-6 pt-6 pb-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-gray-400 text-xs font-medium uppercase tracking-wider mb-1">Total Produk Terjual</p>
                            @php
                                $uidStok = auth()->user()->getAttribute('ID');
                                $totalTerjual = \App\Models\PesananDetail::whereHas('pesanan', function($query) use ($uidStok) { $query->whereHas('detail', function($q) use ($uidStok) { $q->whereHas('produk', function($r) use ($uidStok) { $r->where('user_id', $uidStok); }); })->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim']); })->sum('qty');
                                $totalTransaksi = \App\Models\Pesanan::whereHas('detail', function($query) use ($uidStok) { $query->whereHas('produk', function($q) use ($uidStok) { $q->where('user_id', $uidStok); }); })->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim'])->count();
                                $produkTerjual = \App\Models\Produk::where('user_id', $uidStok)->whereHas('detailPesanan', function($q) { $q->whereHas('pesanan', function($q2) { $q2->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim']); }); })->with(['detailPesanan' => function($q) { $q->whereHas('pesanan', function($q2) { $q2->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim']); }); }])->get()->map(function($produk) { $produk->total_qty = $produk->detailPesanan->sum('qty'); return $produk; })->filter(fn($p) => $p->total_qty > 0)->sortByDesc('total_qty')->take(5)->values();
                                $totalProdukTerjual = $produkTerjual->count();
                                $totalProduk = \App\Models\Produk::where('user_id', $uidStok)->count();
                                $maxQty = $produkTerjual->max('total_qty') ?: 1;
                            @endphp
                            <div class="flex items-baseline gap-2">
                                <h3 class="text-4xl font-extrabold text-gray-800">{{ number_format($totalTerjual) }}</h3>
                                <span class="text-sm text-green-500 font-semibold">unit</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform shadow-md shadow-green-200">
                            <i class="fas fa-shopping-cart text-white text-lg"></i>
                        </div>
                    </div>
                    <div class="flex gap-3 mt-4">
                        <div class="flex-1 bg-green-50 rounded-xl px-3 py-2 text-center"><p class="text-[10px] text-gray-400 uppercase tracking-wide">Transaksi</p><p class="text-lg font-bold text-green-600">{{ $totalTransaksi }}</p></div>
                        <div class="flex-1 bg-pink-50 rounded-xl px-3 py-2 text-center"><p class="text-[10px] text-gray-400 uppercase tracking-wide">Jenis</p><p class="text-lg font-bold text-pink-500">{{ $totalProdukTerjual }}</p></div>
                    </div>
                </div>
                <div class="h-px bg-black/20 mx-6"></div>
                <div class="px-6 py-4">
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3"><i class="fas fa-fire text-pink-400 mr-1"></i> Top Produk Terjual</p>
                    @if($produkTerjual->count() > 0)
                        <div class="space-y-2.5 pr-1">
                            @foreach($produkTerjual as $index => $pTerjual)
                                @php $persen = round(($pTerjual->total_qty / $maxQty) * 100); $rankColors = ['bg-yellow-400', 'bg-gray-300', 'bg-pink-400']; $rankColor = $rankColors[$index] ?? 'bg-gray-200'; @endphp
                                <div class="cursor-default">
                                    <div class="flex items-center justify-between mb-1">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span class="w-5 h-5 {{ $rankColor }} rounded-full flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">{{ $index + 1 }}</span>
                                            <span class="text-xs text-gray-700 font-medium truncate" style="max-width:130px">{{ $pTerjual->nama_produk }}</span>
                                            @if($index === 0)<i class="fas fa-crown text-yellow-400 text-[10px] flex-shrink-0"></i>@endif
                                        </div>
                                        <span class="text-xs font-bold text-gray-700 flex-shrink-0 ml-2">{{ $pTerjual->total_qty }} unit</span>
                                    </div>
                                    <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden"><div class="h-full bg-gradient-to-r from-green-400 to-green-500 rounded-full" style="width: {{ $persen }}%"></div></div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-6"><div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2"><i class="fas fa-box-open text-gray-300 text-xl"></i></div><p class="text-xs text-gray-400">Belum ada produk terjual</p></div>
                    @endif
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-lg self-start">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Info Toko</h3>
                    @php $toko = \App\Models\Toko::where('user_id', auth()->id())->first(); @endphp
                    @if($toko) <a href="{{ route('toko.edit', $toko->id) }}" class="text-pink-600 hover:text-pink-700 text-sm"><i class="fas fa-edit mr-1"></i>Edit</a>
                    @else <a href="{{ route('toko.create') }}" class="text-pink-600 hover:text-pink-700 text-sm"><i class="fas fa-plus mr-1"></i>Buat</a> @endif
                </div>
                @if($toko)
                    <div class="space-y-3">
                        <div class="flex items-center gap-3 p-3 bg-pink-50 rounded-xl">
                            <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center"><i class="fas fa-store text-pink-600"></i></div>
                            <div><p class="text-xs text-gray-500">Nama Toko</p><p class="font-bold text-gray-800">{{ $toko->nama_toko }}</p></div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-blue-50 rounded-xl">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-map-marker-alt text-blue-600"></i></div>
                            <div class="w-full">
                                <p class="text-xs text-gray-500 mb-2">Alamat Lengkap</p>
                                <div class="bg-white border border-blue-100 rounded-lg px-3 py-2 mb-3"><p class="text-sm text-gray-700">{{ $toko->alamat_jalan ?? '-' }}</p></div>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-xs">
                                    <div class="flex gap-1"><span class="text-gray-500 w-20 flex-shrink-0">Provinsi:</span><span class="font-bold text-gray-800">{{ strtoupper($toko->province->name ?? '-') }}</span></div>
                                    <div class="flex gap-1"><span class="text-gray-500 w-20 flex-shrink-0">Kota/Kab:</span><span class="font-bold text-gray-800">{{ strtoupper($toko->city->name ?? '-') }}</span></div>
                                    <div class="flex gap-1"><span class="text-gray-500 w-20 flex-shrink-0">Kecamatan:</span><span class="font-bold text-gray-800">{{ strtoupper($toko->district->name ?? '-') }}</span></div>
                                    <div class="flex gap-1"><span class="text-gray-500 w-20 flex-shrink-0">Desa/Kel:</span><span class="font-bold text-gray-800">{{ strtoupper($toko->village->name ?? '-') }}</span></div>
                                    <div class="flex gap-1"><span class="text-gray-500 w-20 flex-shrink-0">Kode Pos:</span><span class="font-bold text-gray-800">{{ $toko->kode_pos ?? '-' }}</span></div>
                                </div>
                            </div>
                        </div>
                        @if($toko->deskripsi)
                        <div class="flex items-start gap-3 p-3 bg-purple-50 rounded-xl">
                            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center flex-shrink-0"><i class="fas fa-info-circle text-purple-600"></i></div>
                            <div class="min-w-0 flex-1"><p class="text-xs text-gray-500">Deskripsi Toko</p><p class="text-sm text-gray-700 mt-0.5 leading-relaxed break-words whitespace-pre-line">{{ $toko->deskripsi }}</p></div>
                        </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-6">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3"><i class="fas fa-store text-gray-400 text-2xl"></i></div>
                        <p class="text-gray-500 mb-3">Anda belum memiliki toko</p>
                        <a href="{{ route('toko.create') }}" class="inline-flex items-center px-4 py-2 bg-pink-500 text-white rounded-xl hover:bg-pink-600"><i class="fas fa-plus mr-2"></i>Buat Toko</a>
                    </div>
                @endif
            </div>
        </div>

        {{-- ROW 4: PEMBAYARAN + KURIR + PESANAN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-indigo-500 group">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Pembayaran Midtrans</p>
                        @php
                            $uid = auth()->user()->getAttribute('ID');
                            $midtransMetode = ['gopay'=>['label'=>'GoPay / GoPay Later','icon'=>'fa-wallet','color'=>'text-green-500'],'bank_transfer'=>['label'=>'Virtual Account','icon'=>'fa-university','color'=>'text-blue-500'],'credit_card'=>['label'=>'Credit / Debit Card','icon'=>'fa-credit-card','color'=>'text-purple-500'],'shopeepay'=>['label'=>'ShopeePay / SPayLater','icon'=>'fa-shopping-bag','color'=>'text-orange-500'],'dana'=>['label'=>'DANA','icon'=>'fa-money-bill-wave','color'=>'text-blue-400'],'qris'=>['label'=>'QRIS','icon'=>'fa-qrcode','color'=>'text-gray-600'],'alfamart'=>['label'=>'Alfa Group','icon'=>'fa-store','color'=>'text-red-500'],'indomaret'=>['label'=>'Indomaret','icon'=>'fa-store-alt','color'=>'text-red-400'],'akulaku'=>['label'=>'Akulaku PayLater','icon'=>'fa-clock','color'=>'text-yellow-500'],'kredivo'=>['label'=>'Kredivo','icon'=>'fa-hand-holding-usd','color'=>'text-indigo-500']];
                            $statsPerMetode = \App\Models\Pembayaran::whereHas('pesanan', function($q) use ($uid) { $q->whereHas('detail', function($q2) use ($uid) { $q2->whereHas('produk', function($q3) use ($uid) { $q3->where('user_id', $uid); }); }); })->select('metode', \DB::raw('count(*) as total'))->groupBy('metode')->pluck('total', 'metode')->toArray();
                            $totalPembayaran = array_sum($statsPerMetode);
                        @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalPembayaran }}</h3>
                        <p class="text-xs text-indigo-600 mt-1"><i class="fas fa-credit-card mr-1"></i>Total transaksi</p>
                    </div>
                    <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-credit-card text-indigo-600 text-xl"></i></div>
                </div>
                <div class="mt-3">
                    @php $mk = array_slice($midtransMetode,0,5,true); $md = array_slice($midtransMetode,5,5,true); $kk = array_keys($mk); $dk = array_keys($md); @endphp
                    @for($i=0;$i<5;$i++)
                        @php $kKey=$kk[$i];$kInfo=$mk[$kKey];$kJml=$statsPerMetode[$kKey]??0;$dKey=$dk[$i];$dInfo=$md[$dKey];$dJml=$statsPerMetode[$dKey]??0; @endphp
                        <div class="flex items-center gap-1 py-1">
                            <div class="flex items-center justify-between flex-1 px-2 py-1 rounded-lg {{ $kJml>0?'bg-gray-50':'' }}"><div class="flex items-center gap-1 min-w-0"><i class="fas {{ $kInfo['icon'] }} {{ $kInfo['color'] }} text-xs flex-shrink-0"></i><span class="text-xs text-gray-600 truncate">{{ $kInfo['label'] }}</span></div><span class="text-xs font-semibold flex-shrink-0 ml-1 {{ $kJml>0?'text-gray-800':'text-gray-300' }}">{{ $kJml }}x</span></div>
                            <div class="w-px h-5 bg-gray-200 flex-shrink-0"></div>
                            <div class="flex items-center justify-between flex-1 px-2 py-1 rounded-lg {{ $dJml>0?'bg-gray-50':'' }}"><div class="flex items-center gap-1 min-w-0"><i class="fas {{ $dInfo['icon'] }} {{ $dInfo['color'] }} text-xs flex-shrink-0"></i><span class="text-xs text-gray-600 truncate">{{ $dInfo['label'] }}</span></div><span class="text-xs font-semibold flex-shrink-0 ml-1 {{ $dJml>0?'text-gray-800':'text-gray-300' }}">{{ $dJml }}x</span></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-pink-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Kurir</p>
                        @php
                            $uid2 = auth()->user()->getAttribute('ID');
                            $totalKurir = \App\Models\User::where('role','kurir')->count();
                            $kurirTersedia = \App\Models\User::tersedia()->count();
                            $pengirimanAktif = \App\Models\KurirAssignment::whereIn('status',['ditugaskan','dijemput','diantar'])->whereHas('pesanan', function($q) use ($uid2) { $q->whereHas('detail', function($q2) use ($uid2) { $q2->whereHas('produk', function($q3) use ($uid2) { $q3->where('user_id',$uid2); }); }); })->count();
                            $kurirTidakTersedia = $totalKurir - $kurirTersedia;
                            $persenTersedia = $totalKurir > 0 ? round(($kurirTersedia / $totalKurir) * 100) : 0;
                        @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalKurir }}</h3>
                        <p class="text-xs text-pink-600 mt-2"><i class="fas fa-truck mr-1"></i>{{ $kurirTersedia }} tersedia • {{ $pengirimanAktif }} aktif</p>
                    </div>
                    <div class="w-12 h-12 bg-pink-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-truck text-pink-600 text-xl"></i></div>
                </div>
                <div class="mt-4 pt-4 border-t border-black/20 grid grid-cols-2 gap-2">
                    <div class="bg-green-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-green-600">{{ $kurirTersedia }}</p><p class="text-xs text-gray-500 mt-0.5">Tersedia</p></div>
                    <div class="bg-gray-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-gray-500">{{ $kurirTidakTersedia }}</p><p class="text-xs text-gray-500 mt-0.5">Tidak Tersedia</p></div>
                </div>
                <div class="mt-3">
                    <div class="flex justify-between text-xs text-gray-400 mb-1"><span>Tingkat Ketersediaan</span><span>{{ $persenTersedia }}%</span></div>
                    <div class="w-full bg-gray-100 rounded-full h-2"><div class="bg-gradient-to-r from-green-400 to-green-500 h-2 rounded-full" style="width: {{ $persenTersedia }}%"></div></div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-yellow-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Pesanan Masuk</p>
                        @php
                            $uid3 = auth()->user()->getAttribute('ID');
                            $pendingCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid3) { $q->whereHas('produk', function($q2) use ($uid3) { $q2->where('user_id',$uid3); }); })->where('status','pending')->count();
                            $diprosesCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid3) { $q->whereHas('produk', function($q2) use ($uid3) { $q2->where('user_id',$uid3); }); })->where('status','diproses')->count();
                            $dibayarCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid3) { $q->whereHas('produk', function($q2) use ($uid3) { $q2->where('user_id',$uid3); }); })->where('status','dibayar')->count();
                            $totalMasuk = $pendingCount + $diprosesCount + $dibayarCount;
                            $persenDiproses = $totalMasuk > 0 ? round(($diprosesCount / $totalMasuk) * 100) : 0;
                            $persenDibayar  = $totalMasuk > 0 ? round(($dibayarCount  / $totalMasuk) * 100) : 0;
                            $persenPending  = $totalMasuk > 0 ? round(($pendingCount  / $totalMasuk) * 100) : 0;
                        @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $totalMasuk }}</h3>
                        <p class="text-xs text-yellow-600 mt-2"><i class="fas fa-clock mr-1"></i>{{ $pendingCount }} pending • {{ $diprosesCount }} diproses</p>
                    </div>
                    <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-shopping-cart text-yellow-600 text-xl"></i></div>
                </div>
                <div class="mt-4 pt-4 border-t border-black/20 grid grid-cols-3 gap-2">
                    <div class="bg-yellow-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-yellow-600">{{ $pendingCount }}</p><p class="text-xs text-gray-500 mt-0.5">Pending</p></div>
                    <div class="bg-orange-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-orange-500">{{ $dibayarCount }}</p><p class="text-xs text-gray-500 mt-0.5">Dibayar</p></div>
                    <div class="bg-blue-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-blue-500">{{ $diprosesCount }}</p><p class="text-xs text-gray-500 mt-0.5">Diproses</p></div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-blue-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Pesanan Dikirim</p>
                        @php $uid4 = auth()->user()->getAttribute('ID'); $dikirimCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid4) { $q->whereHas('produk', function($q2) use ($uid4) { $q2->where('user_id',$uid4); }); })->where('status','dikirim')->count(); @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $dikirimCount }}</h3>
                        <p class="text-xs text-blue-600 mt-2"><i class="fas fa-shipping-fast mr-1"></i>Sedang dalam pengiriman</p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-shipping-fast text-blue-600 text-xl"></i></div>
                </div>
                <div class="mt-4 pt-4 border-t border-black/20"><div class="bg-blue-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-blue-600">{{ $dikirimCount }}</p><p class="text-xs text-gray-500 mt-0.5">Dalam Perjalanan</p></div></div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-green-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Pesanan Selesai</p>
                        @php $uid5 = auth()->user()->getAttribute('ID'); $selesaiCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid5) { $q->whereHas('produk', function($q2) use ($uid5) { $q2->where('user_id',$uid5); }); })->where('status','selesai')->count(); @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $selesaiCount }}</h3>
                        <p class="text-xs text-green-600 mt-2"><i class="fas fa-check-circle mr-1"></i>Transaksi selesai</p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-check-circle text-green-600 text-xl"></i></div>
                </div>
                <div class="mt-4 pt-4 border-t border-black/20"><div class="bg-green-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-green-600">{{ $selesaiCount }}</p><p class="text-xs text-gray-500 mt-0.5">Transaksi Berhasil</p></div></div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-md stat-card border-l-4 border-red-500 group">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-gray-500 text-sm mb-1">Pesanan Dibatalkan</p>
                        @php $uid6 = auth()->user()->getAttribute('ID'); $dibatalkanCount = \App\Models\Pesanan::whereHas('detail', function($q) use ($uid6) { $q->whereHas('produk', function($q2) use ($uid6) { $q2->where('user_id', $uid6); }); })->where('status', 'dibatalkan')->count(); @endphp
                        <h3 class="text-3xl font-bold text-gray-800">{{ $dibatalkanCount }}</h3>
                        <p class="text-xs text-red-600 mt-2"><i class="fas fa-times-circle mr-1"></i>Pesanan dibatalkan</p>
                    </div>
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-times-circle text-red-600 text-xl"></i></div>
                </div>
                <div class="mt-4 pt-4 border-t border-black/20"><div class="bg-red-50 rounded-xl p-3 text-center"><p class="text-lg font-bold text-red-600">{{ $dibatalkanCount }}</p><p class="text-xs text-gray-500 mt-0.5">Total Dibatalkan</p></div></div>
            </div>
        </div>
    @endif {{-- END PENJUAL --}}

    {{-- ==================== MODAL CETAK PDF ====================== --}}
    @if(auth()->user()->role === 'penjual')
    <div id="cetakPdfModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 flex-shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-pink-100 rounded-xl flex items-center justify-center"><i class="fas fa-file-pdf text-pink-600 text-lg"></i></div>
                    <div><h3 class="text-lg font-bold text-gray-800">Laporan Pendapatan Bulanan</h3><p class="text-xs text-gray-500">Filter bulan lalu cetak sebagai PDF</p></div>
                </div>
                <button onclick="closeCetakPdfModal()" class="w-9 h-9 bg-gray-100 hover:bg-gray-200 rounded-xl flex items-center justify-center transition-colors"><i class="fas fa-times text-gray-500"></i></button>
            </div>
            <div class="px-6 py-4 border-b border-gray-100 flex-shrink-0 bg-gray-50">
                <div class="flex flex-wrap items-center gap-3">
                    <label class="text-sm font-semibold text-gray-700">Filter Bulan:</label>
                    <select id="filterBulanPdf" onchange="loadPendapatanData()" class="border border-gray-200 rounded-xl px-4 py-2 text-sm font-medium text-gray-700 bg-white focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-400 cursor-pointer">
                        <option value="semua">📊 Semua Bulan (Rekap Tahunan)</option>
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}-{{ \Carbon\Carbon::now()->year }}" {{ $m == \Carbon\Carbon::now()->month ? 'selected' : '' }}>{{ \Carbon\Carbon::createFromDate(null, $m, 1)->translatedFormat('F Y') }}</option>
                        @endfor
                    </select>
                    <button onclick="loadPendapatanData()" class="px-4 py-2 bg-pink-500 hover:bg-pink-600 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2"><i class="fas fa-search"></i> Tampilkan</button>
                    <button onclick="printLaporan()" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-semibold transition-colors flex items-center gap-2 ml-auto"><i class="fas fa-print"></i> Print / Simpan PDF</button>
                </div>
            </div>
            <div class="flex-1 overflow-y-auto px-6 py-4" id="cetakPdfContent">
                <div id="pdfLoadingState" class="flex flex-col items-center justify-center py-16"><div class="w-12 h-12 border-4 border-pink-200 border-t-pink-500 rounded-full animate-spin mb-4"></div><p class="text-gray-500 text-sm">Memuat data...</p></div>
                <div id="pdfPreviewArea" class="hidden"></div>
            </div>
        </div>
    </div>
    <div id="printArea" class="hidden"></div>
    <style>
        @media print { body * { visibility: hidden !important; } #printArea, #printArea * { visibility: visible !important; } #printArea { position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; background: white !important; z-index: 99999 !important; } @page { size: A4 landscape; margin: 8mm; } }
    </style>
    <script>
        const penjualNama = "{{ auth()->user()->name }}";
        const allPesananData = {!! json_encode(\App\Models\Pesanan::whereHas('detail', function($q) { $uid = auth()->user()->getAttribute('ID'); $q->whereHas('produk', function($q2) use ($uid) { $q2->where('user_id', $uid); }); })->select(\DB::raw('MONTH(created_at) as bulan'),\DB::raw('YEAR(created_at) as tahun'),\DB::raw('DATE(created_at) as tanggal'),\DB::raw('COUNT(*) as jumlah'),\DB::raw('SUM(total_harga) as total'))->whereIn('status', ['dibayar', 'diproses', 'dikirim', 'selesai'])->groupBy(\DB::raw('DATE(created_at)'),\DB::raw('MONTH(created_at)'),\DB::raw('YEAR(created_at)'))->orderBy('tanggal')->get()->toArray()) !!};
        function openCetakPdfModal() { const modal = document.getElementById('cetakPdfModal'); modal.classList.remove('hidden'); modal.classList.add('flex'); loadPendapatanData(); }
        function closeCetakPdfModal() { const modal = document.getElementById('cetakPdfModal'); modal.classList.add('hidden'); modal.classList.remove('flex'); }
        document.getElementById('cetakPdfModal').addEventListener('click', function(e) { if (e.target === this) closeCetakPdfModal(); });
        function loadPendapatanData() {
            const val = document.getElementById('filterBulanPdf').value;
            document.getElementById('pdfLoadingState').classList.remove('hidden');
            document.getElementById('pdfPreviewArea').classList.add('hidden');
            setTimeout(() => {
                let html = val === 'semua' ? buildLaporanSemuaBulan() : buildLaporanBulanan(...val.split('-').map(Number));
                document.getElementById('pdfLoadingState').classList.add('hidden');
                document.getElementById('pdfPreviewArea').innerHTML = html;
                document.getElementById('pdfPreviewArea').classList.remove('hidden');
            }, 300);
        }
        function buildLaporanBulanan(bulan, tahun) {
            const dataFiltered = allPesananData.filter(d => d.bulan == bulan && d.tahun == tahun);
            const daysInMonth = new Date(tahun, bulan, 0).getDate();
            let rows = [], totalPendapatan = 0, totalPesanan = 0, hariAda = 0;
            for (let d = 1; d <= daysInMonth; d++) {
                const tgl = `${tahun}-${String(bulan).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
                const found = dataFiltered.find(x => x.tanggal === tgl);
                const jml = found ? found.jumlah : 0; const tot = found ? parseFloat(found.total) : 0;
                totalPesanan += jml; totalPendapatan += tot; if (tot > 0) hariAda++;
                const dt = new Date(tgl);
                rows.push({ d, tgl, tglFormat: dt.toLocaleDateString('id-ID', {day:'numeric',month:'long'}), hariNama: dt.toLocaleDateString('id-ID', {weekday:'long'}), jml, tot });
            }
            const rataHari = hariAda > 0 ? totalPendapatan / hariAda : 0;
            const namaBulan = new Date(tahun, bulan-1, 1).toLocaleDateString('id-ID', {month:'long',year:'numeric'});
            const tglCetak = new Date().toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'});
            const half = Math.ceil(rows.length / 2); const colA = rows.slice(0, half); const colB = rows.slice(half);
            function buildRows(arr) { return arr.map(r => { const isWeekend = ['Sabtu','Minggu'].includes(r.hariNama); const bg = r.tot > 0 ? (isWeekend ? '#fff7ed' : '#f0fdf4') : (isWeekend ? '#fef2f2' : 'white'); return `<tr style="background:${bg};"><td style="padding:4px 7px;border-bottom:1px solid #e5e7eb;text-align:center;color:#6b7280;font-size:11px;">${r.d}<\/td><td style="padding:4px 7px;border-bottom:1px solid #e5e7eb;font-size:11px;color:#374151;">${r.tglFormat}<\/td><td style="padding:4px 7px;border-bottom:1px solid #e5e7eb;font-size:11px;color:${isWeekend?'#ef4444':'#374151'};">${r.hariNama}<\/td><td style="padding:4px 7px;border-bottom:1px solid #e5e7eb;text-align:center;font-size:11px;font-weight:600;color:${r.jml>0?'#2563eb':'#9ca3af'};">${r.jml||'-'}<\/td><td style="padding:4px 7px;border-bottom:1px solid #e5e7eb;text-align:right;font-size:11px;font-weight:600;color:${r.tot>0?'#16a34a':'#9ca3af'};">${r.tot>0?'Rp '+formatRupiah(r.tot):'-'}<\/td><\/tr>`; }).join(''); }
            const th = `<thead><tr style="background:linear-gradient(90deg,#1f2937,#374151);"><th style="padding:6px 7px;color:white;font-size:11px;text-align:center;">Tgl<\/th><th style="padding:6px 7px;color:white;font-size:11px;text-align:left;">Tanggal<\/th><th style="padding:6px 7px;color:white;font-size:11px;text-align:left;">Hari<\/th><th style="padding:6px 7px;color:white;font-size:11px;text-align:center;">Psn<\/th><th style="padding:6px 7px;color:white;font-size:11px;text-align:right;">Pendapatan<\/th><\/tr><\/thead>`;
            return `<div id="laporanPrintable" style="font-family:'Segoe UI',sans-serif;color:#1f2937;"><div style="background:linear-gradient(135deg,#ec489a,#f472b6);border-radius:10px;padding:14px 20px;margin-bottom:12px;color:white;display:flex;justify-content:space-between;align-items:center;"><div><div style="font-size:10px;text-transform:uppercase;letter-spacing:1px;opacity:0.8;">Laporan Pendapatan</div><div style="font-size:20px;font-weight:800;">${namaBulan}</div><div style="font-size:12px;opacity:0.85;">Toko: ${penjualNama}</div></div><div style="text-align:right;"><div style="font-size:10px;opacity:0.75;">Dicetak pada</div><div style="font-size:11px;font-weight:600;">${tglCetak} WIB</div></div></div><div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:12px;"><div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 12px;"><div style="font-size:9px;color:#6b7280;text-transform:uppercase;">Total Pendapatan</div><div style="font-size:16px;font-weight:800;color:#16a34a;">Rp ${formatRupiah(totalPendapatan)}</div></div><div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:10px 12px;"><div style="font-size:9px;color:#6b7280;text-transform:uppercase;">Total Pesanan</div><div style="font-size:16px;font-weight:800;color:#2563eb;">${totalPesanan} Pesanan</div></div><div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;padding:10px 12px;"><div style="font-size:9px;color:#6b7280;text-transform:uppercase;">Rata-rata / Hari Aktif</div><div style="font-size:16px;font-weight:800;color:#ea580c;">Rp ${formatRupiah(rataHari)}</div><div style="font-size:9px;color:#9ca3af;">${hariAda} dari ${daysInMonth} hari aktif</div></div></div><div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;"><div style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;"><table style="width:100%;border-collapse:collapse;">${th}<tbody>${buildRows(colA)}</tbody></table></div><div style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;"><table style="width:100%;border-collapse:collapse;">${th}<tbody>${buildRows(colB)}</tbody><tfoot><tr style="background:#f9fafb;border-top:2px solid #e5e7eb;"><td colspan="3" style="padding:7px 8px;font-weight:700;font-size:12px;color:#374151;">TOTAL<\/td><td style="padding:7px 8px;text-align:center;font-weight:800;font-size:13px;color:#2563eb;">${totalPesanan}<\/td><td style="padding:7px 8px;text-align:right;font-weight:800;font-size:13px;color:#16a34a;">Rp ${formatRupiah(totalPendapatan)}<\/td></tr></tfoot></table></div></div></div>`;
        }
        function buildLaporanSemuaBulan() {
            const tglCetak = new Date().toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric',hour:'2-digit',minute:'2-digit'});
            const grouped = {}; allPesananData.forEach(d => { const key = `${d.tahun}-${String(d.bulan).padStart(2,'0')}`; if (!grouped[key]) grouped[key] = {bulan:d.bulan,tahun:d.tahun,jumlah:0,total:0}; grouped[key].jumlah += parseInt(d.jumlah); grouped[key].total += parseFloat(d.total); });
            const keys = Object.keys(grouped).sort(); if (keys.length === 0) return `<div id="laporanPrintable" style="text-align:center;padding:40px;color:#9ca3af;"><div style="font-size:48px;">📭</div><p>Belum ada data transaksi</p></div>`;
            let grandTotal = 0, grandPesanan = 0, tableRows = ''; const maxTotal = Math.max(...keys.map(k => grouped[k].total), 1);
            keys.forEach((key, i) => { const item = grouped[key]; const namaBln = new Date(item.tahun, item.bulan-1, 1).toLocaleDateString('id-ID', {month:'long',year:'numeric'}); const persen = Math.round((item.total/maxTotal)*100); grandTotal += item.total; grandPesanan += item.jumlah; tableRows += `<tr style="${i%2===0?'background:#f9fafb;':'background:white;'}"><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;text-align:center;font-size:13px;color:#6b7280;">${i+1}<\/td><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;font-size:13px;font-weight:600;color:#374151;">${namaBln}<\/td><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;text-align:center;font-size:13px;font-weight:600;color:#2563eb;">${item.jumlah}<\/td><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;text-align:right;font-size:13px;font-weight:700;color:#16a34a;">Rp ${formatRupiah(item.total)}<\/td><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;"><div style="display:flex;align-items:center;gap:8px;"><div style="flex:1;background:#e5e7eb;border-radius:99px;height:8px;overflow:hidden;"><div style="width:${persen}%;background:linear-gradient(90deg,#f472b6,#ec489a);height:100%;border-radius:99px;"></div></div><span style="font-size:11px;color:#6b7280;">${persen}%</span></div><\/td><td style="padding:9px 12px;border-bottom:1px solid #e5e7eb;text-align:right;font-size:12px;color:#6b7280;">Rp ${formatRupiah(item.jumlah>0?item.total/item.jumlah:0)}<\/td><\/tr>`; });
            const bulanTerbaik = keys.reduce((best,key) => grouped[key].total > grouped[best].total ? key : best, keys[0]);
            const namaBulanTerbaik = new Date(grouped[bulanTerbaik].tahun, grouped[bulanTerbaik].bulan-1, 1).toLocaleDateString('id-ID', {month:'long',year:'numeric'});
            return `<div id="laporanPrintable" style="font-family:'Segoe UI',sans-serif;color:#1f2937;"><div style="background:linear-gradient(135deg,#ec489a,#f472b6);border-radius:12px;padding:24px 28px;margin-bottom:20px;color:white;"><div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;"><div><div style="font-size:11px;text-transform:uppercase;opacity:0.8;">📊 Rekap Semua Bulan</div><div style="font-size:24px;font-weight:800;">Laporan Pendapatan Keseluruhan</div><div style="font-size:13px;opacity:0.85;">Toko: ${penjualNama} • ${keys.length} bulan</div></div><div style="text-align:right;"><div style="font-size:11px;opacity:0.75;">Dicetak pada</div><div style="font-size:12px;font-weight:600;">${tglCetak} WIB</div></div></div></div><div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:20px;"><div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px;"><div style="font-size:10px;color:#6b7280;text-transform:uppercase;">Total Pendapatan</div><div style="font-size:17px;font-weight:800;color:#16a34a;">Rp ${formatRupiah(grandTotal)}</div></div><div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:12px 14px;"><div style="font-size:10px;color:#6b7280;text-transform:uppercase;">Total Pesanan</div><div style="font-size:17px;font-weight:800;color:#2563eb;">${grandPesanan}</div></div><div style="background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:12px 14px;"><div style="font-size:10px;color:#6b7280;text-transform:uppercase;">Rata-rata / Bulan</div><div style="font-size:17px;font-weight:800;color:#ea580c;">Rp ${formatRupiah(grandTotal/keys.length)}</div></div><div style="background:#faf5ff;border:1px solid #e9d5ff;border-radius:10px;padding:12px 14px;"><div style="font-size:10px;color:#6b7280;text-transform:uppercase;">Bulan Terbaik</div><div style="font-size:13px;font-weight:800;color:#7c3aed;">${namaBulanTerbaik}</div></div></div><div style="border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;"><div style="background:#f8fafc;padding:12px 16px;border-bottom:1px solid #e5e7eb;font-size:13px;font-weight:700;color:#374151;">📋 Ringkasan Pendapatan Per Bulan</div><table style="width:100%;border-collapse:collapse;"><thead><tr style="background:linear-gradient(90deg,#ec489a,#f472b6);"><th style="padding:10px 12px;color:white;font-size:12px;text-align:center;">#<\/th><th style="padding:10px 12px;color:white;font-size:12px;text-align:left;">Bulan<\/th><th style="padding:10px 12px;color:white;font-size:12px;text-align:center;">Pesanan<\/th><th style="padding:10px 12px;color:white;font-size:12px;text-align:right;">Pendapatan<\/th><th style="padding:10px 12px;color:white;font-size:12px;text-align:left;">Proporsi<\/th><th style="padding:10px 12px;color:white;font-size:12px;text-align:right;">Rata-rata/Pesanan<\/th><\/tr><\/thead><tbody>${tableRows}</tbody><tfoot><tr style="background:#1f2937;"><td colspan="2" style="padding:11px 12px;font-weight:700;font-size:13px;color:white;">GRAND TOTAL (${keys.length} Bulan)<\/td><td style="padding:11px 12px;text-align:center;font-weight:800;font-size:14px;color:#93c5fd;">${grandPesanan}<\/td><td style="padding:11px 12px;text-align:right;font-weight:800;font-size:14px;color:#86efac;">Rp ${formatRupiah(grandTotal)}<\/td><td><\/td><td style="padding:11px 12px;text-align:right;font-size:12px;color:#d1d5db;">Rp ${formatRupiah(grandPesanan>0?grandTotal/grandPesanan:0)}/pesanan<\/td><\/tr><\/tfoot><\/table></div></div>`;
        }
        function printLaporan() {
            const content = document.getElementById('laporanPrintable');
            if (!content) { alert('Harap klik Tampilkan terlebih dahulu.'); return; }
            const printArea = document.getElementById('printArea');
            printArea.innerHTML = `<div style="font-family:'Segoe UI',sans-serif;padding:20px;background:white;">${content.innerHTML}</div>`;
            printArea.style.cssText = 'display:block;position:fixed;top:0;left:0;width:100%;background:white;z-index:99999;';
            setTimeout(() => { window.print(); printArea.style.display = 'none'; printArea.innerHTML = ''; }, 300);
        }
        function formatRupiah(n) { return Math.round(n).toLocaleString('id-ID'); }
    </script>
    @endif

    {{-- ========================= DASHBOARD USER ======================= --}}
    @if(auth()->user()->role === 'user')
    @php
        $userId = auth()->id();
        $jumlahKeranjangDashboard = \App\Models\Keranjang::where('user_id', $userId)->count();
        $jumlahPesananUser = \App\Models\Pesanan::where('user_id', $userId)->count();
        $pesananProsesUser = \App\Models\Pesanan::where('user_id', $userId)->whereIn('status', ['dibayar','diproses','dikirim'])->count();
        $pesananSelesaiUser = \App\Models\Pesanan::where('user_id', $userId)->where('status', 'selesai')->count();
        $queryProduk = \App\Models\Produk::with(['user','kategori'])->where('stok', '>', 0);
        if (request('kategori')) { $queryProduk->where('kategori_id', request('kategori')); }
        if (request('search')) { $queryProduk->where('nama_produk', 'LIKE', '%'.request('search').'%'); }
        $produkList = $queryProduk->latest()->paginate(12);
        $kategoris = \App\Models\Kategori::all();
    @endphp
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white p-5 rounded-2xl shadow-md stat-card border-l-4 border-pink-500 group"><div class="flex items-start justify-between"><div><p class="text-gray-500 text-xs mb-1">Total Pesanan</p><h3 class="text-3xl font-bold text-gray-800">{{ $jumlahPesananUser }}</h3><a href="{{ route('pesanan.index') }}" class="text-xs text-pink-600 mt-2 block hover:underline"><i class="fas fa-arrow-right mr-1"></i>Lihat semua</a></div><div class="w-11 h-11 bg-pink-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-clipboard-list text-pink-600 text-lg"></i></div></div></div>
        <div class="bg-white p-5 rounded-2xl shadow-md stat-card border-l-4 border-blue-500 group"><div class="flex items-start justify-between"><div><p class="text-gray-500 text-xs mb-1">Sedang Diproses</p><h3 class="text-3xl font-bold text-gray-800">{{ $pesananProsesUser }}</h3><p class="text-xs text-blue-600 mt-2"><i class="fas fa-truck mr-1"></i>Dalam perjalanan</p></div><div class="w-11 h-11 bg-blue-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-truck text-blue-600 text-lg"></i></div></div></div>
        <div class="bg-white p-5 rounded-2xl shadow-md stat-card border-l-4 border-green-500 group"><div class="flex items-start justify-between"><div><p class="text-gray-500 text-xs mb-1">Pesanan Selesai</p><h3 class="text-3xl font-bold text-gray-800">{{ $pesananSelesaiUser }}</h3><p class="text-xs text-green-600 mt-2"><i class="fas fa-check-circle mr-1"></i>Berhasil</p></div><div class="w-11 h-11 bg-green-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-check-circle text-green-600 text-lg"></i></div></div></div>
        <div class="bg-white p-5 rounded-2xl shadow-md stat-card border-l-4 border-purple-500 group"><div class="flex items-start justify-between"><div><p class="text-gray-500 text-xs mb-1">Di Keranjang</p><h3 class="text-3xl font-bold text-gray-800">{{ $jumlahKeranjangDashboard }}</h3><a href="{{ route('keranjang.index') }}" class="text-xs text-purple-600 mt-2 block hover:underline"><i class="fas fa-arrow-right mr-1"></i>Lihat keranjang</a></div><div class="w-11 h-11 bg-purple-100 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform"><i class="fas fa-shopping-cart text-purple-600 text-lg"></i></div></div></div>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-gray-100 p-4 mb-6 w-full">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3 flex-1"><div class="relative flex-1"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fas fa-search text-gray-400"></i></div><input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Cari Berdasarkan Nama Produk..." class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent text-sm w-full"></div></div>
            <div class="flex items-center gap-3 flex-wrap">
                <div class="relative"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><i class="fas fa-tags text-gray-400"></i></div><select id="kategoriFilter" class="pl-10 pr-8 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-500 text-sm appearance-none bg-white min-w-[180px]"><option value="">🏷 Semua Kategori</option>@foreach($kategoris as $kat)<option value="{{ strtolower($kat->nama ?? $kat->nama_kategori ?? '') }}">{{ $kat->nama ?? $kat->nama_kategori ?? 'Kategori' }}</option>@endforeach</select><div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none"><i class="fas fa-chevron-down text-gray-400 text-xs"></i></div></div>
                <div class="flex gap-2">
                    <button onclick="setSortFilter('latest')" id="btnLatest" class="flex items-center gap-1.5 px-4 py-2.5 rounded-lg text-sm font-semibold transition border border-gray-200 bg-white text-gray-600 hover:border-pink-400 hover:text-pink-500"><i class="fas fa-clock text-xs"></i> Terbaru</button>
                    <button onclick="setSortFilter('terlaris')" id="btnTerlaris" class="flex items-center gap-1.5 px-4 py-2.5 rounded-lg text-sm font-semibold transition border border-gray-200 bg-white text-gray-600 hover:border-pink-400 hover:text-pink-500"><i class="fas fa-fire text-xs"></i> Terlaris</button>
                </div>
                <button onclick="resetFilter()" class="p-2.5 bg-gray-100 text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-200 transition"><i class="fas fa-undo-alt"></i></button>
            </div>
        </div>
    </div>

    <script>
        let currentSort = '';
        function filterProduk() {
            const search = document.getElementById('searchInput').value.toLowerCase().trim();
            const kategori = document.getElementById('kategoriFilter').value.toLowerCase().trim();
            const cards = Array.from(document.querySelectorAll('.product-card'));
            let filteredCards = cards.filter(card => { const nama = card.querySelector('h3')?.textContent.toLowerCase().trim() || ''; const katBadge = card.querySelector('.badge-kategori')?.textContent.toLowerCase().trim() || ''; return (!search || nama.includes(search)) && (!kategori || katBadge.includes(kategori)); });
            if (currentSort === 'latest') { filteredCards = filteredCards.filter(c => c.querySelector('.badge-new')); filteredCards.sort((a,b) => new Date(b.dataset.tanggal||0) - new Date(a.dataset.tanggal||0)); }
            else if (currentSort === 'terlaris') { filteredCards = filteredCards.filter(c => c.querySelector('.badge-bestseller')); filteredCards.sort((a,b) => parseInt(b.dataset.terjual||0) - parseInt(a.dataset.terjual||0)); }
            cards.forEach(c => c.style.display = 'none'); filteredCards.forEach(c => c.style.display = 'flex');
            const emptyState = document.getElementById('emptyState');
            if (emptyState) { if (filteredCards.length === 0 && (currentSort||search||kategori)) emptyState.classList.remove('hidden'); else emptyState.classList.add('hidden'); }
        }
        function setSortFilter(type) {
            currentSort = type;
            ['btnLatest','btnTerlaris'].forEach(id => { const btn = document.getElementById(id); btn.classList.remove('bg-pink-500','text-white','border-pink-500'); btn.classList.add('bg-white','text-gray-600','border-gray-200'); });
            const active = document.getElementById(type === 'latest' ? 'btnLatest' : 'btnTerlaris');
            active.classList.add('bg-pink-500','text-white','border-pink-500'); active.classList.remove('bg-white','text-gray-600','border-gray-200');
            filterProduk();
        }
        function resetFilter() {
            document.getElementById('searchInput').value = ''; document.getElementById('kategoriFilter').value = ''; currentSort = '';
            ['btnLatest','btnTerlaris'].forEach(id => { const btn = document.getElementById(id); btn.classList.remove('bg-pink-500','text-white','border-pink-500'); btn.classList.add('bg-white','text-gray-600','border-gray-200'); });
            document.querySelectorAll('.product-card').forEach(c => c.style.display = 'flex');
            const emptyState = document.getElementById('emptyState'); if (emptyState) emptyState.classList.add('hidden');
        }
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('searchInput')?.addEventListener('input', filterProduk);
            document.getElementById('kategoriFilter')?.addEventListener('change', filterProduk);
        });
    </script>

    <div class="flex items-center justify-between mb-5">
        <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2"><span class="w-1 h-6 bg-pink-500 rounded-full inline-block"></span>@if(request('search')) Hasil pencarian "{{ request('search') }}" @elseif(request('kategori')) Produk @else Semua Produk @endif</h2>
        <a href="{{ route('produk.index') }}" class="text-sm text-pink-600 hover:text-pink-700 font-semibold flex items-center gap-1 hover:underline">Lihat Semua Produk <i class="fas fa-arrow-right text-xs"></i></a>
    </div>

    @if($produkList->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 mb-8" id="productContainer">
            @foreach($produkList as $produk)
            @php
                $firstFotoDashboard = null;
                if ($produk->foto) { foreach(explode('|', $produk->foto) as $item) { $item = trim($item); if (str_contains($item, ':')) { [, $path] = explode(':', $item, 2); $path = trim($path); if ($path) { $firstFotoDashboard = $path; break; } } elseif ($item) { $firstFotoDashboard = $item; break; } } }
                $terjualProduk = \App\Models\PesananDetail::where('produk_id', $produk->id)->whereHas('pesanan', function($q) { $q->whereIn('status', ['selesai', 'dibayar', 'diproses', 'dikirim']); })->sum('qty');
                $ulasanProduk = \App\Models\Ulasan::where('produk_id', $produk->id)->get();
                $avgRating = $ulasanProduk->count() > 0 ? round($ulasanProduk->avg('bintang'), 1) : 0;
                $jumlahUlasan = $ulasanProduk->count();
                $tokoInfo = \App\Models\Toko::where('user_id', $produk->user_id)->first();
                $lokasiToko = $tokoInfo && $tokoInfo->city ? $tokoInfo->city->name : ($tokoInfo && $tokoInfo->district ? $tokoInfo->district->name : 'Lokasi tidak tersedia');
                $namaKategori = $produk->kategori->nama ?? $produk->kategori->nama_kategori ?? 'Umum';
                $isNewProduct = $produk->created_at >= now()->subDays(7);
                $warnaArr = $produk->warna ? array_filter(explode(',', $produk->warna)) : [];
                $ukuranArr = $produk->ukuran ? array_filter(explode(',', $produk->ukuran)) : [];
            @endphp
            <div class="product-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-1 transition-all duration-300" data-index="{{ $loop->index }}" data-tanggal="{{ $produk->created_at->toISOString() }}" data-terjual="{{ $terjualProduk }}">
                <div class="relative bg-gray-50 overflow-hidden" style="height:320px;">
                    @if($firstFotoDashboard) <img src="{{ asset('storage/' . $firstFotoDashboard) }}" alt="{{ $produk->nama_produk }}" class="product-img w-full h-full object-contain p-3 transition-transform duration-500" loading="lazy">
                    @else <div class="w-full h-full flex flex-col items-center justify-center text-gray-200"><i class="fas fa-fill-drip text-6xl mb-2"></i><span class="text-xs text-gray-300">Tidak ada gambar</span></div> @endif
                    <span class="badge-kategori absolute top-2 left-2 bg-pink-500 text-white text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm">{{ $namaKategori }}</span>
                    @if($produk->stok <= 3) <span class="absolute top-2 right-2 bg-red-500 text-white text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm">Sisa {{ $produk->stok }}</span>
                    @elseif($produk->stok <= 10) <span class="absolute top-2 right-2 bg-amber-400 text-white text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm">Stok {{ $produk->stok }}</span>
                    @else <span class="absolute top-2 right-2 bg-green-500 text-white text-[10px] font-semibold px-2.5 py-1 rounded-full shadow-sm">Stok {{ $produk->stok }}</span> @endif
                    @if($terjualProduk >= 3) <div class="badge-bestseller absolute bottom-2 left-2 flex items-center gap-1 bg-[#ffb900] text-[#5d4037] text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-md z-10"><i class="fas fa-crown text-[9px]"></i><span>BEST SELLER</span></div> @endif
                    @if($isNewProduct && $terjualProduk < 3) <div class="badge-new absolute bottom-2 left-2 flex items-center gap-1 bg-pink-500 text-white text-[10px] font-extrabold px-2.5 py-1 rounded-full shadow-md z-10"><i class="fas fa-seedling text-[9px]"></i><span>NEW</span></div> @endif
                    <div class="card-actions-overlay absolute inset-0 bg-black/30 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300"><a href="{{ route('produk.show', $produk->id) }}" class="w-11 h-11 bg-white rounded-full flex items-center justify-center text-pink-500 hover:bg-pink-500 hover:text-white transition shadow-lg transform hover:scale-110"><i class="fas fa-eye"></i></a></div>
                </div>
                <div class="p-4 flex flex-col flex-1">
                    <h3 class="font-semibold text-gray-800 text-sm line-clamp-2 mb-2 leading-snug min-h-[40px]">{{ $produk->nama_produk }}</h3>
                    <div class="flex items-center gap-2 mb-3">
                        @if(count($warnaArr) > 0) <span class="flex items-center gap-1 text-[10px] text-gray-500 bg-gray-100 px-2 py-1 rounded-full"><i class="fas fa-palette text-purple-400 text-[8px]"></i>{{ count($warnaArr) }} varian</span> @endif
                        @if(count($ukuranArr) > 0) <span class="flex items-center gap-1 text-[10px] text-gray-500 bg-gray-100 px-2 py-1 rounded-full"><i class="fas fa-ruler text-blue-400 text-[8px]"></i>{{ count($ukuranArr) }} ukuran</span> @endif
                    </div>
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-lg font-bold text-pink-500">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                        <span class="flex items-center gap-1 text-[11px] {{ $terjualProduk > 0 ? 'text-pink-500 bg-pink-50' : 'text-gray-400 bg-gray-50' }} px-2 py-0.5 rounded-full"><i class="fas fa-fire text-[9px]"></i>{{ $terjualProduk > 0 ? number_format($terjualProduk).' terjual' : '0 terjual' }}</span>
                    </div>
                    <div class="border-t border-gray-100 mb-3"></div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center gap-0.5">
                            @if($avgRating > 0) @for($star=1;$star<=5;$star++) @if($star<=floor($avgRating)) <i class="fas fa-star text-yellow-400 text-[11px]"></i> @elseif($star-$avgRating<1) <i class="fas fa-star-half-alt text-yellow-400 text-[11px]"></i> @else <i class="far fa-star text-gray-200 text-[11px]"></i> @endif @endfor
                            <span class="text-[11px] font-semibold text-gray-600 ml-1">{{ $avgRating }}</span><span class="text-[11px] text-gray-400">({{ $jumlahUlasan }})</span>
                            @else @for($star=1;$star<=5;$star++) <i class="far fa-star text-gray-200 text-[11px]"></i> @endfor <span class="text-[11px] text-gray-400 ml-1">Belum ada</span> @endif
                        </div>
                        <div class="flex items-center gap-1 text-[11px] text-gray-400"><i class="fas fa-map-marker-alt text-pink-300 text-[10px]"></i><span class="truncate max-w-[80px]">{{ $lokasiToko }}</span></div>
                    </div>
                    <a href="{{ route('produk.show', $produk->id) }}" class="mt-auto w-full flex items-center justify-center gap-2 py-2.5 bg-pink-500 hover:bg-pink-600 active:scale-95 text-white rounded-xl text-xs font-semibold transition-all duration-200 shadow-sm"><i class="fas fa-bolt text-[11px]"></i> Beli Sekarang</a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 flex justify-center">{{ $produkList->appends(request()->query())->links() }}</div>
        <div id="emptyState" class="hidden bg-white rounded-2xl shadow-md p-16 text-center mt-4"><div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"><i class="fas fa-box-open text-gray-300 text-4xl"></i></div><h3 class="text-lg font-semibold text-gray-600 mb-2">Produk tidak ditemukan</h3><p class="text-gray-400 text-sm">Coba kata kunci atau kategori yang berbeda</p></div>
    @else
        <div class="bg-white rounded-2xl shadow-md p-16 text-center"><div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4"><i class="fas fa-box-open text-gray-300 text-4xl"></i></div><h3 class="text-lg font-semibold text-gray-600 mb-2">Produk tidak ditemukan</h3><p class="text-gray-400 text-sm mb-5">Belum ada produk yang tersedia saat ini.</p></div>
    @endif
    @endif {{-- END USER --}}

</div>{{-- END CONTENT --}}

{{-- ======================= MODAL PENDAPATAN ======================= --}}
<div id="pendapatanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display:none;backdrop-filter:blur(4px);">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95">
        <div class="flex justify-between items-center p-6 border-b border-gray-100"><div><h3 class="text-xl font-bold text-gray-800" id="modalTitle">Detail Pendapatan</h3><p class="text-sm text-gray-500" id="modalTanggal"></p></div><button onclick="hideModal()" class="text-gray-400 hover:text-gray-600"><i class="fas fa-times text-2xl"></i></button></div>
        <div class="p-6 space-y-4">
            <div class="flex justify-between items-center p-4 bg-yellow-50 rounded-xl"><div class="flex items-center"><span class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></span><span class="text-sm font-medium text-gray-700">{{ Carbon\Carbon::now()->translatedFormat('F Y') }}</span></div><span class="text-lg font-bold text-gray-800" id="modalPendapatanIni">Rp 0</span></div>
            <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl"><div class="flex items-center"><span class="w-3 h-3 bg-gray-400 rounded-full mr-3"></span><span class="text-sm font-medium text-gray-700">{{ Carbon\Carbon::now()->subMonth()->translatedFormat('F Y') }}</span></div><span class="text-lg font-bold text-gray-800" id="modalPendapatanLalu">Rp 0</span></div>
            <div class="flex justify-between items-center p-4 bg-blue-50 rounded-xl"><div class="flex items-center"><i class="fas fa-calendar-day text-blue-500 mr-3"></i><span class="text-sm font-medium text-gray-700">Hari</span></div><span class="text-lg font-bold text-gray-800" id="modalHari"></span></div>
            <div id="modalWeekend" class="hidden"><div class="flex justify-between items-center p-4 bg-orange-50 rounded-xl"><div class="flex items-center"><i class="fas fa-umbrella-beach text-orange-500 mr-3"></i><span class="text-sm font-medium text-gray-700">Weekend</span></div><span class="text-sm font-bold text-orange-600">Libur</span></div></div>
        </div>
        <div class="flex justify-end p-6 border-t border-gray-100"><button onclick="hideModal()" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition-colors font-medium">Tutup</button></div>
    </div>
</div>

{{-- ======================= MODAL ULASAN ======================= --}}
<div id="ulasanModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" style="display:none;">
    <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full mx-4 transform transition-all duration-300 scale-95 max-h-[90vh] flex flex-col">
        <div class="flex justify-between items-center p-6 border-b border-gray-100 flex-shrink-0"><div><h3 class="text-xl font-bold text-gray-800">Ulasan Produk</h3><p class="text-sm text-gray-500" id="modalUlasanProduk"></p></div><button onclick="hideUlasanModal()" class="text-gray-400 hover:text-gray-600 transition"><i class="fas fa-times text-2xl"></i></button></div>
        <div class="p-6 overflow-y-auto flex-1" id="modalUlasanContent"></div>
    </div>
</div>

<style>
    .komentar-truncate { overflow: hidden; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; word-break: break-word; }
    .ulasan-text { display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; word-wrap: break-word; white-space: normal; }
    .ulasan-text.expanded { -webkit-line-clamp: unset; display: block; overflow: visible; }
</style>

<script>
    // ===================== DROPDOWN USER =====================
    function toggleUserDropdown(event) {
        event.stopPropagation();
        const dropdown = document.getElementById('dropdownMenu');
        const icon = document.getElementById('dropdownIcon');
        if (!dropdown) return;
        const isHidden = dropdown.classList.contains('hidden');
        if (isHidden) {
            dropdown.classList.remove('hidden');
            if (icon) icon.style.transform = 'rotate(180deg)';
        } else {
            dropdown.classList.add('hidden');
            if (icon) icon.style.transform = 'rotate(0deg)';
        }
    }

    // ===================== TUTUP SAAT KLIK LUAR =====================
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('dropdownMenu');
        const userDropdown = document.getElementById('userDropdown');
        const icon = document.getElementById('dropdownIcon');
        if (dropdown && userDropdown && !userDropdown.contains(event.target)) {
            dropdown.classList.add('hidden');
            if (icon) icon.style.transform = 'rotate(0deg)';
        }
    });

    // ===================== MODAL PENDAPATAN =====================
    function showPendapatanDetail(data) {
        const modal = document.getElementById('pendapatanModal');
        const modalBox = modal.querySelector('.bg-white');
        document.getElementById('modalTitle').textContent = 'Detail Pendapatan';
        document.getElementById('modalTanggal').textContent = data.tanggal + ' (' + data.hari_nama + ')';
        document.getElementById('modalHari').textContent = data.hari_nama + ', ' + data.tanggal;
        document.getElementById('modalPendapatanIni').textContent = 'Rp ' + data.pendapatan_ini.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        document.getElementById('modalPendapatanLalu').textContent = 'Rp ' + data.pendapatan_lalu.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        const weekendDiv = document.getElementById('modalWeekend');
        if (data.is_weekend) weekendDiv.classList.remove('hidden'); else weekendDiv.classList.add('hidden');
        modal.style.display = 'flex';
        setTimeout(() => { modalBox.classList.remove('scale-95'); modalBox.classList.add('scale-100'); }, 10);
    }
    function hideModal() {
        const modal = document.getElementById('pendapatanModal');
        const modalBox = modal.querySelector('.bg-white');
        modalBox.classList.remove('scale-100'); modalBox.classList.add('scale-95');
        setTimeout(() => { modal.style.display = 'none'; }, 200);
    }

    // ===================== MODAL ULASAN =====================
    function showUlasanProduk(produkId, produkNama) {
        const modal = document.getElementById('ulasanModal');
        const content = document.getElementById('modalUlasanContent');
        const modalBox = modal.querySelector('.bg-white');
        document.getElementById('modalUlasanProduk').textContent = produkNama;
        content.innerHTML = `<div class="text-center py-8"><div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-gray-200 border-t-pink-500"></div><p class="text-sm text-gray-500 mt-2">Memuat ulasan...</p></div>`;
        modal.style.display = 'flex';
        setTimeout(() => { modalBox.classList.remove('scale-95'); modalBox.classList.add('scale-100'); }, 10);
        fetch(`/api/produk/${produkId}/detail`).then(r => r.json()).then(data => {
            const ulasan = data.ulasan || [];
            if (ulasan.length === 0) { content.innerHTML = `<div class="text-center py-12"><i class="far fa-comment-dots text-gray-200 text-6xl mb-4 block"></i><p class="text-gray-400 font-medium">Belum ada ulasan</p></div>`; return; }
            const avg = (ulasan.reduce((s, u) => s + (u.bintang || 0), 0) / ulasan.length).toFixed(1);
            const ulasanHtml = ulasan.map((u, idx) => {
                const komentar = u.komentar || 'Tidak ada komentar';
                const bintangHtml = '<i class="fas fa-star text-yellow-400"></i>'.repeat(u.bintang||0) + '<i class="far fa-star text-yellow-400"></i>'.repeat(5-(u.bintang||0));
                const toggleBtn = komentar.length > 60 ? `<button onclick="toggleKomentar(${idx})" id="btn-${idx}" data-expanded="false" class="mt-1 text-xs font-semibold text-pink-500 hover:text-pink-600 flex items-center gap-1 cursor-pointer"><i class="fas fa-chevron-down text-[10px]"></i> Baca selengkapnya</button>` : '';
                return `<div class="p-4 rounded-xl border border-gray-100 bg-white shadow-sm"><div class="flex justify-between items-center mb-3"><div class="flex items-center gap-3"><div class="w-8 h-8 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center font-bold text-xs">${(u.user?.name||'A').charAt(0).toUpperCase()}</div><span class="text-sm font-bold text-gray-800">${u.user?.name||'Pembeli'}</span></div><div class="flex text-[12px]">${bintangHtml}</div></div><p id="komentar-${idx}" class="text-sm text-gray-600 italic leading-relaxed komentar-truncate">"${komentar}"</p>${toggleBtn}</div>`;
            }).join('');
            content.innerHTML = `<div class="flex items-center justify-between p-4 bg-pink-50 rounded-2xl mb-6 border border-pink-100"><div><span class="text-[10px] uppercase font-bold text-pink-400">Rating Produk</span><p class="text-3xl font-black text-pink-600">${avg} <span class="text-lg">/ 5.0</span></p></div><div class="text-right"><span class="text-[10px] uppercase font-bold text-pink-400">Total Ulasan</span><p class="text-2xl font-black text-pink-600">${ulasan.length}</p></div></div><div class="space-y-4">${ulasanHtml}</div>`;
        }).catch(() => { content.innerHTML = '<p class="text-center text-red-500 py-10">Gagal memuat data.</p>'; });
    }
    function toggleKomentar(idx) {
        const el = document.getElementById(`komentar-${idx}`); const btn = document.getElementById(`btn-${idx}`);
        if (btn.dataset.expanded === 'true') { el.style.cssText = 'overflow:hidden;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;word-break:break-word;'; btn.dataset.expanded = 'false'; btn.innerHTML = `<i class="fas fa-chevron-down text-[10px]"></i> Baca selengkapnya`; }
        else { el.style.cssText = 'overflow:visible;display:block;word-break:break-word;'; btn.dataset.expanded = 'true'; btn.innerHTML = `<i class="fas fa-chevron-up text-[10px]"></i> Sembunyikan`; }
    }
    function hideUlasanModal() {
        const modal = document.getElementById('ulasanModal'); const modalBox = modal.querySelector('.bg-white');
        modalBox.classList.remove('scale-100'); modalBox.classList.add('scale-95');
        setTimeout(() => { modal.style.display = 'none'; }, 200);
    }

    // ===================== NOTIFIKASI RESTOK =====================
    async function loadNotifikasi() {
        try {
            const res = await fetch('{{ route("restok.list") }}');
            const data = await res.json();
            const list = document.getElementById('notifList');
            const badge = document.getElementById('notifBadge');
            if (!list || !badge) return;
            if (data.length === 0) { list.innerHTML = `<div class="px-4 py-8 text-center"><div class="w-12 h-12 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-3"><i class="fas fa-check text-green-500"></i></div><p class="text-gray-500 text-sm">Stok semua produk aman</p></div>`; badge.style.display = 'none'; }
            else { badge.style.display = 'flex'; badge.textContent = data.length; list.innerHTML = data.map(p => `<a href="{{ route('restok.index') }}" class="flex items-center gap-3 px-4 py-4 hover:bg-pink-50 border-b border-gray-50 transition"><div class="w-10 h-10 ${p.stok===0?'bg-red-100 text-red-600':'bg-amber-100 text-amber-600'} rounded-full flex items-center justify-center flex-shrink-0"><i class="fas ${p.stok===0?'fa-times-circle':'fa-exclamation-triangle'} text-sm"></i></div><div class="flex-1 min-w-0"><p class="text-sm font-bold text-gray-800 truncate">${p.nama_produk}</p><p class="text-xs ${p.stok===0?'text-red-500 font-bold':'text-amber-600'}">${p.stok===0?'Stok Habis!':'Tersisa '+p.stok+' unit'}</p></div></a>`).join(''); }
        } catch(e) { console.error("Gagal memuat notifikasi:", e); }
    }

    // ===================== DOM READY =====================
    document.addEventListener('DOMContentLoaded', () => {
        loadNotifikasi();
        window.addEventListener('click', (e) => {
            const ulasanModal = document.getElementById('ulasanModal');
            if (e.target === ulasanModal) hideUlasanModal();
            const pendapatanModal = document.getElementById('pendapatanModal');
            if (e.target === pendapatanModal) hideModal();
        });
    });
</script>
</body>
</html>