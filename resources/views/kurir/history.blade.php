<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengiriman - Glow Beauty</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', 'Inter', sans-serif; }

        .nav-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-link:hover { background-color: #fef2f8; color: #ec489a; }

        .active-nav {
            background-color: #fef2f8;
            color: #ec489a;
            border: 1px solid #fbcfe8;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .history-card {
            transition: all 0.3s ease;
        }
        .history-card:hover {
            transform: translateX(5px);
            background-color: #fef2f8;
        }

        .badge-selesai {
            background-color: #d1fae5;
            color: #065f46;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background-color: rgba(0,0,0,0.9);
        }

        .modal-content {
            max-width: 90%;
            max-height: 90%;
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
        }

        .close-modal {
            position: absolute; top: 20px; right: 35px;
            color: white; font-size: 40px; cursor: pointer;
        }
        
        .bg-gradient-pink {
            background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%);
        }
        
        .border-pink-light {
            border-color: #fbcfe8;
        }
    </style>
</head>
<body class="bg-gradient-pink min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white/95 backdrop-blur-md border-b border-pink-light shadow-sm sticky top-0 z-50 w-full">
        <div class="px-4 sm:px-6 lg:px-8 py-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">

                <div class="flex items-center gap-3 mb-3 md:mb-0">
                    <div class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-500 rounded-lg flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-lg">✨</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-800">Glow Beauty</h1>
                        <p class="text-xs text-pink-400">Riwayat Pengiriman Skincare</p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-1">
                    <a href="{{ route('kurir.dashboard') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg text-gray-600 hover:bg-pink-50 hover:text-pink-600 transition">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>

                    <a href="{{ route('kurir.history') }}"
                        class="flex items-center gap-2 px-4 py-2 rounded-lg active-nav">
                        <i class="fas fa-history"></i> Riwayat
                    </a>
                </div>

                <!-- USER DROPDOWN -->
                <div class="relative" id="userDropdown">
                    <button onclick="toggleDropdown()"
                        class="flex items-center gap-3 px-3 py-2 hover:bg-pink-50 rounded-xl transition-all duration-200 border border-transparent hover:border-pink-200 group">
                        <div class="w-9 h-9 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-semibold shadow-md">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="hidden md:block text-left">
                            <p class="text-sm font-medium text-gray-700 group-hover:text-pink-600">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-gray-500">
                                <i class="fas fa-truck mr-1 text-pink-500"></i> Kurir
                            </p>
                        </div>
                        <i class="fas fa-chevron-down text-sm text-gray-400 group-hover:text-pink-600 transition-transform duration-200" id="dropdownIcon"></i>
                    </button>

                    <div id="dropdownMenu" class="hidden absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-xl border border-gray-100 py-2 z-50">
                        <div class="px-4 py-4 border-b border-gray-100">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-pink-500 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                                    <p class="text-sm text-gray-500">{{ Auth::user()->email }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-pink-100 text-pink-600 rounded-full text-xs font-medium">
                                        <i class="fas fa-truck mr-1"></i> Kurir
                                    </span>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 hover:bg-pink-50 text-gray-700 transition group">
                            <div class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center group-hover:bg-pink-100">
                                <i class="fas fa-user text-gray-500 group-hover:text-pink-600"></i>
                            </div>
                            <div>
                                <p class="font-medium">Profil Saya</p>
                                <p class="text-xs text-gray-500">Lihat dan edit profil</p>
                            </div>
                        </a>

                        <div class="border-t border-gray-100 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-red-50 text-red-600 transition group">
                                    <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center group-hover:bg-red-100">
                                        <i class="fas fa-sign-out-alt text-red-500"></i>
                                    </div>
                                    <div class="text-left">
                                        <p class="font-medium">Keluar</p>
                                        <p class="text-xs text-red-400">Akhiri sesi</p>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">

        <!-- HEADER SECTION -->
        <div class="relative overflow-hidden bg-gradient-to-r from-pink-400 to-pink-500 rounded-xl px-8 py-5 mb-6 shadow-md">
            <div class="absolute right-32 top-1/2 -translate-y-1/2 opacity-10">
                <i class="fas fa-history text-white text-8xl"></i>
                <i class="fas fa-spa text-white text-6xl absolute -top-10 -right-10"></i>
            </div>
            <div class="relative z-10 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 p-3 rounded-xl">
                        <i class="fas fa-history text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-3xl font-bold text-white">Riwayat Pengiriman Skincare</h2>
                        <p class="text-pink-100 text-lg">Daftar pengiriman skincare yang telah selesai</p>
                    </div>
                </div>
                <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg text-white text-sm">
                    <i class="fas fa-check-circle mr-2"></i> {{ $history->total() }} pengiriman
                </span>
            </div>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-xl shadow-sm border border-pink-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kode Pesanan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Pembeli</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Diterima</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Catatan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Foto Bukti</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($history as $index => $item)
                        <tr class="hover:bg-pink-50/50 transition history-card">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $history->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="font-medium text-gray-800">{{ $item->pesanan->kode_pesanan }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $item->pesanan->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->pesanan->user->no_hp }}</p>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap font-medium text-pink-600">
                                Rp {{ number_format($item->pesanan->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $item->tanggal_diterima->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">
                                {{ $item->catatan ?? '-' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->foto_bukti)
                                <button onclick="openModal('{{ asset('storage/'.$item->foto_bukti) }}')"
                                        class="px-3 py-1 bg-pink-100 text-pink-700 rounded-lg text-sm hover:bg-pink-200 transition flex items-center gap-1">
                                    <i class="fas fa-image"></i> Lihat
                                </button>
                                @else
                                <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                        <i class="fas fa-history text-gray-400 text-2xl"></i>
                                    </div>
                                    <p class="text-gray-500 font-medium">Belum ada riwayat pengiriman skincare</p>
                                    <p class="text-sm text-gray-400 mt-1">Pengiriman yang selesai akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($history->hasPages())
            <div class="px-6 py-4 border-t border-pink-100">
                {{ $history->links() }}
            </div>
            @endif
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close-modal" onclick="closeModal()"><i class="fas fa-times"></i></span>
        <img class="modal-content" id="modalImage">
    </div>

    <script>
        function toggleDropdown() {
            const menu = document.getElementById('dropdownMenu');
            const icon = document.getElementById('dropdownIcon');
            menu.classList.toggle('hidden');
            icon.style.transform = menu.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
        }

        document.addEventListener('click', function(e) {
            const dropdown = document.getElementById('userDropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                const menu = document.getElementById('dropdownMenu');
                const icon = document.getElementById('dropdownIcon');
                if (menu) menu.classList.add('hidden');
                if (icon) icon.style.transform = 'rotate(0deg)';
            }
        });

        // Modal functions
        let modal = document.getElementById('imageModal');
        let modalImg = document.getElementById('modalImage');

        function openModal(src) {
            modalImg.src = src;
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Click outside to close
        window.onclick = function(event) {
            if (event.target == modal) {
                closeModal();
            }
        }

        // Escape key to close
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && modal.style.display === 'block') {
                closeModal();
            }
        });
    </script>
</body>
</html>