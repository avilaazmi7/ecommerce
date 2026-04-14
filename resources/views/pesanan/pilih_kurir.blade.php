<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kurir - Glow Beauty</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        .kurir-card {
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid #fbcfe8;
        }

        .kurir-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(244, 114, 182, 0.2);
            border-color: #f472b6;
        }

        .kurir-card.selected {
            border-color: #f472b6;
            background-color: #fef2f8;
            transform: scale(1.02);
        }

        .radio-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #fbcfe8;
            display: inline-block;
            position: relative;
            transition: all 0.2s ease;
        }

        .radio-indicator.selected {
            border-color: #f472b6;
            background-color: #f472b6;
            box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.2);
        }

        .radio-indicator.selected::after {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: white;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .kurir-radio:checked + .kurir-card {
            border-color: #f472b6;
            background-color: #fef2f8;
        }

        /* Toast notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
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
    <!-- MAIN CONTENT -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">

<!-- HEADER - PILIH KURIR (SEDERHANA) -->
<div class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 p-6 text-white shadow-xl w-full">
    {{-- Background Decorations --}}
    <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
        <i class="fas fa-truck text-8xl absolute top-10 right-10"></i>
        <i class="fas fa-leaf text-7xl absolute bottom-0 right-32"></i>
        <i class="fas fa-spa text-6xl absolute top-20 right-48"></i>
    </div>
    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-16 -mb-16"></div>
    
    <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                <i class="fas fa-truck text-white text-2xl"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-white">Pilih Kurir</h2>
                <p class="text-pink-100 text-sm">Pilih kurir untuk mengirim pesanan skincare 
                    <span class="font-semibold text-white">{{ $pesanan->kode_pesanan }}</span>
                </p>
            </div>
        </div>
    </div>
</div>

        <!-- INFO PESANAN -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border-l-4 border-pink-500 border border-pink-100">
            <h3 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-shopping-bag text-pink-500"></i>
                Informasi Pesanan Skincare
            </h3>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Kode Pesanan</p>
                    <p class="font-medium text-gray-800">{{ $pesanan->kode_pesanan }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Total Harga</p>
                    <p class="font-bold text-pink-600">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Pembeli</p>
                    <p class="font-medium text-gray-800">{{ $pesanan->user->name }}</p>
                </div>
            </div>
        </div>

<!-- TOAST ERROR ALERT - POJOK KANAN BAWAH (MERAH) -->
@if($errors->any())
<div id="toast-error"
    class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-white border border-red-200 shadow-2xl rounded-2xl px-5 py-4 max-w-sm w-full"
    style="animation: slideInRight 0.4s ease;">
    <div class="w-10 h-10 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0">
        <i class="fas fa-exclamation-circle text-white text-lg"></i>
    </div>
    <div class="flex-1 min-w-0">
        <p class="font-semibold text-gray-800 text-sm">Terjadi Kesalahan!</p>
        <ul class="text-gray-500 text-xs mt-0.5 list-disc list-inside">
            @foreach($errors->all() as $error)
                <li class="truncate">{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    <button onclick="closeErrorToast()" class="text-gray-400 hover:text-gray-600 flex-shrink-0 ml-1">
        <i class="fas fa-times text-xs"></i>
    </button>
    <!-- Progress bar -->
    <div class="absolute bottom-0 left-0 h-1 bg-red-500 rounded-b-2xl" id="errorToastProgress"
        style="width: 100%; transition: width 5s linear;"></div>
</div>

<style>
@keyframes slideInRight {
    from { opacity: 0; transform: translateX(100px); }
    to   { opacity: 1; transform: translateX(0); }
}
@keyframes slideOutRight {
    from { opacity: 1; transform: translateX(0); }
    to   { opacity: 0; transform: translateX(100px); }
}
</style>

<script>
    // Jalankan progress bar
    setTimeout(() => {
        const bar = document.getElementById('errorToastProgress');
        if (bar) bar.style.width = '0%';
    }, 100);

    // Auto-hide setelah 5 detik
    setTimeout(() => closeErrorToast(), 5100);

    function closeErrorToast() {
        const toast = document.getElementById('toast-error');
        if (toast) {
            toast.style.animation = 'slideOutRight 0.3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }
    }
</script>
@endif

        <!-- FORM PILIH KURIR -->
        <form action="{{ route('pesanan.masuk.proses-dengan-kurir', $pesanan->id) }}" method="POST" id="pilihKurirForm">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
@forelse($daftarKurir as $kurir)
    <label class="cursor-pointer block kurir-label" data-id="{{ $kurir->getAttribute('ID') }}">
        <input type="radio"
               name="kurir_id"
               value="{{ $kurir->getAttribute('ID') }}"
               class="hidden kurir-radio"
               {{ old('kurir_id') == $kurir->getAttribute('ID') ? 'checked' : '' }}
               required>
        <div class="kurir-card bg-white rounded-xl shadow-sm p-5 border-2 transition-all
            {{ old('kurir_id') == $kurir->getAttribute('ID') ? 'selected' : '' }}">
            <div class="flex items-start gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-pink-100 to-pink-200 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-pink-600 font-bold text-xl">{{ substr($kurir->name, 0, 1) }}</span>
                </div>
                <div class="flex-1">
                    <h4 class="font-semibold text-gray-800">{{ $kurir->name }}</h4>
                    <p class="text-sm text-gray-500 flex items-center gap-1 mt-1">
                        <i class="fas fa-phone-alt text-pink-400 text-xs"></i>
                        {{ $kurir->no_hp }}
                    </p>
                    <p class="text-xs text-gray-400 flex items-center gap-1 mt-2">
                        <i class="fas fa-envelope text-pink-400"></i>
                        {{ $kurir->email }}
                    </p>
                    <div class="mt-3 flex items-center gap-1">
                        <i class="fas fa-circle text-green-500 text-xs"></i>
                        <span class="text-xs text-green-600">Aktif</span>
                    </div>
                </div>
                <div class="flex-shrink-0">
                    <div class="radio-indicator {{ old('kurir_id') == $kurir->getAttribute('ID') ? 'selected' : '' }}"></div>
                </div>
            </div>
        </div>
    </label>
@empty
                    <div class="col-span-full text-center py-12 bg-gray-50 rounded-xl border border-pink-100">
                        <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-truck text-gray-400 text-2xl"></i>
                        </div>
                        <p class="text-gray-500 font-medium">Tidak ada kurir tersedia</p>
                        <p class="text-sm text-gray-400 mt-1">Silakan tambahkan kurir terlebih dahulu</p>
                    </div>
                @endforelse
            </div>

            @if($daftarKurir->count() > 0)
                <div class="flex justify-end gap-3">
                    <a href="{{ route('pesanan.masuk.index') }}"
                        class="px-6 py-3 border-2 border-pink-300 text-gray-600 rounded-xl font-semibold hover:bg-pink-50 transition">
                        Batal
                    </a>
                    <button type="submit" id="submitBtn"
                        class="px-8 py-3 bg-gradient-to-r from-pink-400 to-pink-500 text-white rounded-xl font-semibold hover:from-pink-500 hover:to-pink-600 transition shadow-lg flex items-center gap-2
                        {{ old('kurir_id') ? '' : 'opacity-50 cursor-not-allowed' }}"
                        {{ old('kurir_id') ? '' : 'disabled' }}>
                        <i class="fas fa-truck"></i>
                        Proses dengan Kurir
                    </button>
                </div>
            @endif
        </form>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-pink-500 mb-4"></div>
            <p class="text-gray-700 font-medium">Memproses pesanan skincare...</p>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const submitBtn = document.getElementById('submitBtn');
            const form = document.getElementById('pilihKurirForm');
            const loadingOverlay = document.getElementById('loadingOverlay');

            // Klik pada LABEL sudah otomatis check radio-nya
            // Kita hanya perlu listen perubahan pada radio
            document.querySelectorAll('.kurir-radio').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    // Reset semua card
                    document.querySelectorAll('.kurir-card').forEach(c => {
                        c.classList.remove('selected');
                    });
                    document.querySelectorAll('.radio-indicator').forEach(r => {
                        r.classList.remove('selected');
                    });

                    // Highlight card yang dipilih
                    const label = this.closest('.kurir-label');
                    label.querySelector('.kurir-card').classList.add('selected');
                    label.querySelector('.radio-indicator').classList.add('selected');

                    // Enable submit button
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                });
            });

            // HAPUS event listener pada kurir-card (penyebab konflik!)
            // Biarkan HTML <label> yang menangani klik secara native

            // Cek old input saat page load
            const checkedRadio = document.querySelector('.kurir-radio:checked');
            if (checkedRadio) {
                checkedRadio.dispatchEvent(new Event('change'));
            }

            // Submit handler
            form.addEventListener('submit', function (e) {
                const selected = document.querySelector('.kurir-radio:checked');
                if (!selected) {
                    e.preventDefault();
                    alert('Silakan pilih kurir terlebih dahulu!');
                    return false;
                }

                console.log('kurir_id dikirim:', selected.value); // debug
                loadingOverlay.classList.remove('hidden');
                loadingOverlay.classList.add('flex');
            });
        });
    </script>
</body>
</html>