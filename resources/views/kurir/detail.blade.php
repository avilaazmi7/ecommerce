<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penugasan - Glow Beauty</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Leaflet CSS untuk peta -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        .detail-card {
            transition: all 0.3s ease;
        }

        .detail-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(244, 114, 182, 0.15);
        }

        .status-badge {
            padding: 6px 16px;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-ditugaskan {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-dijemput {
            background-color: #fef3c7;
            color: #b45309;
        }

        .status-diantar {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .status-selesai {
            background-color: #d1fae5;
            color: #065f46;
        }

        .action-btn {
            transition: all 0.2s ease;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        #map {
            height: 300px;
            width: 100%;
            border-radius: 0.75rem;
            z-index: 1;
        }

        #trackingMap {
            height: 350px;
            width: 100%;
            border-radius: 0.75rem;
            border: 2px solid #f472b6;
            z-index: 1;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }

        .photo-item {
            position: relative;
            aspect-ratio: 1;
            border-radius: 0.5rem;
            overflow: hidden;
            cursor: pointer;
        }

        .photo-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .photo-item:hover img {
            transform: scale(1.1);
        }

        .photo-item:hover .photo-overlay {
            opacity: 1;
        }

        .photo-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.9);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            display: block;
            max-width: 90%;
            max-height: 90%;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: zoomIn 0.3s ease;
        }

        @keyframes zoomIn {
            from {
                transform: translate(-50%, -50%) scale(0.1);
            }

            to {
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .close-modal {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #f1f1f1;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            z-index: 10000;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
        }

        .close-modal:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: rotate(90deg);
        }

        .zoom-controls {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            background-color: rgba(0, 0, 0, 0.5);
            padding: 10px 20px;
            border-radius: 50px;
            z-index: 10000;
        }

        .zoom-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: 0.3s;
        }

        .zoom-btn:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .zoom-level {
            color: white;
            font-size: 16px;
            min-width: 60px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Custom markers */
        .custom-div-icon {
            background: transparent;
            border: none;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(244, 114, 182, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(244, 114, 182, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(244, 114, 182, 0);
            }
        }

        .marker-toko {
            background-color: #f472b6;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .marker-tujuan {
            background-color: #22c55e;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .marker-kurir {
            background-color: #ec489a;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            animation: pulse 1.5s infinite;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-item {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0.75rem;
            top: 1.5rem;
            bottom: -1rem;
            width: 2px;
            background: #fbcfe8;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-dot {
            position: absolute;
            left: 0;
            top: 0.25rem;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .timeline-dot.completed {
            background-color: #10b981;
            color: white;
        }

        .timeline-dot.active {
            background-color: #f472b6;
            color: white;
            animation: pulse 1.5s infinite;
        }

        .timeline-dot.pending {
            background-color: #e5e7eb;
            color: #9ca3af;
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
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-pink-400 to-pink-500 rounded-lg flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-lg">✨</span>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-gray-800">Glow Beauty</h1>
                        <p class="text-xs text-pink-400">Detail Penugasan</p>
                    </div>
                </div>

                <a href="{{ route('kurir.dashboard') }}"
                    class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:bg-pink-50 hover:text-pink-600 rounded-lg transition">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6">

        <!-- HEADER -->
        <div
            class="relative overflow-hidden bg-gradient-to-r from-pink-400 to-pink-500 rounded-xl px-8 py-6 mb-6 shadow-md">
            <div class="absolute right-32 top-1/2 -translate-y-1/2 opacity-10">
                <i class="fas fa-truck text-white text-8xl"></i>
                <i class="fas fa-spa text-white text-6xl absolute -top-10 -right-10"></i>
            </div>
            <div class="relative z-10">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-white mb-1">Detail Penugasan</h2>
                        <p class="text-pink-100">{{ $assignment->pesanan->kode_pesanan }}</p>
                    </div>
                    <span class="status-badge status-{{ $assignment->status }}">
                        <i class="fas {{ $assignment->status_icon }}"></i>
                        {{ strtoupper($assignment->status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- NOTIFICATION -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-check-circle mr-2"></i>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow-sm" role="alert">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <p>{{ session('error') }}</p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Informasi Utama -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Informasi Pesanan -->
                <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-pink-600"></i>
                        </div>
                        Informasi Pesanan Skincare
                    </h3>

                    @php
                        // Tentukan status display berdasarkan assignment
                        $statusDisplay = $assignment->pesanan->status;
                        $statusLabel = strtoupper($assignment->pesanan->status);
                        $additionalLabel = '';
                        
                        if($assignment->status == 'ditugaskan') {
                            $statusDisplay = 'diproses';
                            $statusLabel = 'DIPROSES';
                            $additionalLabel = '(DIKEMAS)';
                        } elseif(in_array($assignment->status, ['dijemput', 'diantar'])) {
                            $statusDisplay = 'dikirim';
                            $statusLabel = 'DIKIRIM';
                            $additionalLabel = '';
                        } elseif($assignment->status == 'selesai') {
                            $statusDisplay = 'selesai';
                            $statusLabel = 'SELESAI';
                            $additionalLabel = '';
                        }

                        // Tentukan warna berdasarkan status display
                        $statusColor = match($statusDisplay) {
                            'pending' => 'yellow',
                            'dibayar' => 'blue',
                            'diproses' => 'pink',
                            'dikirim' => 'purple',
                            'selesai' => 'green',
                            'dibatalkan' => 'red',
                            default => 'gray'
                        };
                        
                        $statusIcon = match($statusDisplay) {
                            'pending' => 'fa-clock',
                            'dibayar' => 'fa-credit-card',
                            'diproses' => 'fa-box-open',
                            'dikirim' => 'fa-truck',
                            'selesai' => 'fa-check-circle',
                            'dibatalkan' => 'fa-times-circle',
                            default => 'fa-circle'
                        };
                    @endphp

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Kode Pesanan</p>
                            <p class="font-semibold text-gray-800">{{ $assignment->pesanan->kode_pesanan }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tanggal Pesan</p>
                            <p class="font-semibold text-gray-800">
                                {{ $assignment->pesanan->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Total Harga</p>
                            <p class="font-bold text-pink-600">Rp
                                {{ number_format($assignment->pesanan->total_harga, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Status Pesanan</p>
                            <span
                                class="inline-flex items-center gap-1 px-3 py-1 bg-{{ $statusColor }}-100 text-{{ $statusColor }}-700 rounded-full text-xs font-medium">
                                <i class="fas {{ $statusIcon }}"></i>
                                {{ $statusLabel }}
                                @if($additionalLabel)
                                    <span class="text-xs bg-white/30 px-2 py-0.5 rounded-full ml-1">{{ $additionalLabel }}</span>
                                @endif
                            </span>
                            
                            @if($assignment->status == 'ditugaskan')
                                <span class="text-xs text-blue-600 block mt-2">
                                    <i class="fas fa-info-circle"></i> Menunggu Anda menjemput pesanan skincare
                                </span>
                            @elseif($assignment->status == 'dijemput')
                                <span class="text-xs text-green-600 block mt-2">
                                    <i class="fas fa-check-circle"></i> Anda sudah menjemput pesanan, segera antar ke alamat tujuan
                                </span>
                            @elseif($assignment->status == 'diantar')
                                <span class="text-xs text-purple-600 block mt-2">
                                    <i class="fas fa-truck"></i> Pesanan skincare sedang dalam perjalanan
                                </span>
                            @elseif($assignment->status == 'selesai')
                                <span class="text-xs text-green-600 block mt-2">
                                    <i class="fas fa-check-circle"></i> Pengiriman selesai
                                </span>
                            @endif
                        </div>
                    </div>

@if($assignment->pesanan->catatan)
    @php
        // Coba parse JSON — jika berhasil, ambil data ongkir untuk ditampilkan
        $catatanData = json_decode($assignment->pesanan->catatan, true);
        $isJson      = is_array($catatanData);

        // Data yang ingin ditampilkan ke kurir
        $ongkirDetail   = $isJson ? ($catatanData['detail'] ?? null) : null;
        $ongkirNominal  = $isJson ? ($catatanData['ongkir'] ?? null) : null;
        $beratTotal     = $isJson ? ($catatanData['berat_total'] ?? null) : null;
        $jarakKm        = $isJson ? ($catatanData['jarak_km'] ?? null) : null;
        $menggunakanJarak = $isJson ? ($catatanData['menggunakan_jarak'] ?? false) : false;
        $kategoriProvinsi = $isJson ? ($catatanData['kategori_provinsi'] ?? null) : null;

        // Jika catatan bukan JSON (teks biasa dari user), tampilkan apa adanya
        $catatanTeks = !$isJson ? $assignment->pesanan->catatan : null;
    @endphp

    <div class="mt-4 pt-4 border-t border-pink-100">

        {{-- Jika catatan teks biasa dari user --}}
        @if($catatanTeks)
            <p class="text-sm text-gray-500 mb-2">Catatan Pesanan</p>
            <div class="bg-gray-50 p-3 rounded-lg">
                <p class="text-gray-700">{{ $catatanTeks }}</p>
            </div>
        @endif

        {{-- Jika JSON — tampilkan ringkasan ongkir dengan rapi --}}
        @if($isJson && $ongkirNominal !== null)
            <p class="text-sm font-semibold text-gray-600 mb-2 flex items-center gap-1">
                <i class="fas fa-truck text-pink-400"></i> Informasi Pengiriman
            </p>
            <div class="bg-pink-50 border border-pink-100 rounded-lg p-3 space-y-1.5 text-xs text-gray-600">

                {{-- Ongkir --}}
                <div class="flex justify-between">
                    <span class="text-gray-500">Ongkos Kirim</span>
                    <span class="font-semibold text-pink-600">
                        Rp {{ number_format($ongkirNominal, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Berat --}}
                @if($beratTotal !== null)
                <div class="flex justify-between">
                    <span class="text-gray-500">Berat Paket Skincare</span>
                    <span class="font-medium">{{ number_format($beratTotal, 0, ',', '.') }} gram</span>
                </div>
                @endif

                {{-- Jarak --}}
                @if($jarakKm !== null && $menggunakanJarak)
                <div class="flex justify-between">
                    <span class="text-gray-500">Jarak Pengiriman</span>
                    <span class="font-medium">{{ $jarakKm }} km</span>
                </div>
                @endif

                {{-- Kategori Provinsi --}}
                @if($kategoriProvinsi)
                <div class="flex justify-between">
                    <span class="text-gray-500">Kategori</span>
                    <span class="font-medium
                        {{ $kategoriProvinsi === 'Beda Provinsi' ? 'text-red-500' : 'text-green-600' }}">
                        {{ $kategoriProvinsi }}
                    </span>
                </div>
                @endif

                {{-- Detail perhitungan --}}
                @if($ongkirDetail)
                <div class="pt-1.5 mt-1 border-t border-pink-200">
                    <p class="text-gray-400 mb-0.5">Detail perhitungan:</p>
                    <p class="text-gray-600 leading-relaxed">{{ $ongkirDetail }}</p>
                </div>
                @endif
            </div>
        @endif
    </div>
@endif
                </div>

                <!-- Informasi Pembeli -->
                <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-pink-600"></i>
                        </div>
                        Informasi Pembeli
                    </h3>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Nama</p>
                            <p class="font-semibold text-gray-800">{{ $assignment->pesanan->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 mb-1">No. HP</p>
                            <p class="font-semibold text-gray-800">{{ $assignment->pesanan->user->no_hp ?? '-' }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-sm text-gray-500 mb-1">Email</p>
                            <p class="font-semibold text-gray-800">{{ $assignment->pesanan->user->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Alamat Pengiriman -->
                <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-map-marker-alt text-pink-600"></i>
                        </div>
                        Alamat Pengiriman
                    </h3>

                    <div class="mb-4">
                        <p class="text-sm text-gray-700 leading-relaxed">
                            {{ $assignment->pesanan->alamat->alamat_lengkap ?? 'Alamat tidak tersedia' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Provinsi</p>
                            <p class="font-medium text-gray-800">
                                {{ $assignment->pesanan->alamat->province->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Kota/Kab</p>
                            <p class="font-medium text-gray-800">{{ $assignment->pesanan->alamat->city->name ?? '-' }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Kecamatan</p>
                            <p class="font-medium text-gray-800">
                                {{ $assignment->pesanan->alamat->district->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Desa/Kel</p>
                            <p class="font-medium text-gray-800">
                                {{ $assignment->pesanan->alamat->village->name ?? '-' }}</p>
                        </div>
                    </div>

                    @if($assignment->pesanan->alamat->kode_pos)
                        <div class="mt-3">
                            <p class="text-xs text-gray-500">Kode Pos</p>
                            <p class="font-medium text-gray-800">{{ $assignment->pesanan->alamat->kode_pos }}</p>
                        </div>
                    @endif
                </div>

                <!-- Peta Lokasi -->
<div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-map text-pink-600"></i>
        </div>
        Rute Pengiriman
    </h3>
    <div id="map" class="h-80"></div>
</div>
            </div>

            <!-- Sidebar Kanan -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Status Update -->
                @if(in_array($assignment->status, ['ditugaskan', 'dijemput', 'diantar']))
                    <div class="bg-white rounded-xl shadow-sm p-6 detail-card border-l-4 border-pink-500 border border-pink-100">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-sync-alt text-pink-600"></i>
                            </div>
                            Update Status
                        </h3>

                        <form action="{{ route('kurir.update-status', $assignment->id) }}" method="POST"
                            enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Status Selanjutnya</label>
                                <select name="status" required id="statusSelect"
                                    class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                    <option value="">Pilih Status</option>
                                    @foreach($assignment->next_statuses as $nextStatus)
                                        <option value="{{ $nextStatus }}" data-status="{{ $nextStatus }}">
                                            {{ ucfirst($nextStatus) }}
                                            @if($nextStatus == 'dijemput') - Ambil Barang
                                            @elseif($nextStatus == 'diantar') - Dalam Pengantaran
                                            @elseif($nextStatus == 'selesai') - Telah Diterima
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="infoMessage" class="hidden p-3 rounded-lg text-sm">
                                <!-- Pesan akan diisi oleh JavaScript -->
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="2" id="catatan"
                                    class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent"
                                    placeholder="Tambahkan catatan..."></textarea>
                            </div>

                            <div id="fotoBuktiField">
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Foto Bukti
                                    @if($assignment->status == 'diantar')
                                        <span class="text-red-500">* (Wajib jika selesai)</span>
                                    @endif
                                </label>
                                <input type="file" name="foto_bukti" id="fotoBukti" accept="image/*"
                                    class="w-full px-4 py-2 border border-pink-200 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-transparent">
                                <p class="text-xs text-gray-500 mt-1">Maksimal 2MB. Format: JPG, JPEG, PNG</p>
                            </div>

                            <button type="submit" id="submitBtn"
                                class="w-full py-3 bg-pink-500 text-white rounded-lg font-semibold hover:bg-pink-600 transition action-btn">
                                <i class="fas fa-save mr-2"></i> Update Status
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Timeline Status -->
                <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-history text-pink-600"></i>
                        </div>
                        Timeline Pengiriman
                    </h3>

                    <div class="space-y-4">
                        <!-- Ditugaskan -->
                        <div class="timeline-item">
                            <div class="timeline-dot completed">
                                <i class="fas fa-check text-xs"></i>
                            </div>
                            <div class="ml-8">
                                <p class="font-medium text-gray-800">Ditugaskan</p>
                                <p class="text-xs text-gray-500">{{ $assignment->created_at->format('d M Y H:i') }}</p>
                            </div>
                        </div>

                        <!-- Dijemput -->
                        <div class="timeline-item">
                            <div class="timeline-dot {{ $assignment->status != 'ditugaskan' ? 'completed' : 'pending' }}">
                                @if($assignment->status != 'ditugaskan')
                                    <i class="fas fa-check text-xs"></i>
                                @else
                                    <i class="fas fa-circle text-xs"></i>
                                @endif
                            </div>
                            <div class="ml-8">
                                <p class="font-medium text-gray-800">Dijemput</p>
                                <p class="text-xs text-gray-500">
                                    @if($assignment->status != 'ditugaskan')
                                        {{ $assignment->updated_at->format('d M Y H:i') }}
                                    @else
                                        Belum dijemput
                                    @endif
                                </p>
                                @if($assignment->status == 'ditugaskan')
                                    <p class="text-xs text-blue-600 mt-1">Menunggu Anda menjemput</p>
                                @endif
                            </div>
                        </div>

                        <!-- Diantar -->
                        <div class="timeline-item">
                            <div class="timeline-dot {{ in_array($assignment->status, ['diantar', 'selesai']) ? 'completed' : 'pending' }}">
                                @if(in_array($assignment->status, ['diantar', 'selesai']))
                                    <i class="fas fa-check text-xs"></i>
                                @else
                                    <i class="fas fa-circle text-xs"></i>
                                @endif
                            </div>
                            <div class="ml-8">
                                <p class="font-medium text-gray-800">Diantar</p>
                                <p class="text-xs text-gray-500">
                                    @if(in_array($assignment->status, ['diantar', 'selesai']))
                                        {{ $assignment->updated_at->format('d M Y H:i') }}
                                    @elseif($assignment->status == 'dijemput')
                                        Segera antar pesanan
                                    @else
                                        Belum diantar
                                    @endif
                                </p>
                                @if($assignment->status == 'dijemput')
                                    <p class="text-xs text-purple-600 mt-1">Silakan antar pesanan skincare</p>
                                @endif
                            </div>
                        </div>

                        <!-- Selesai -->
                        <div class="timeline-item">
                            <div class="timeline-dot {{ $assignment->status == 'selesai' ? 'completed' : 'pending' }}">
                                @if($assignment->status == 'selesai')
                                    <i class="fas fa-check text-xs"></i>
                                @else
                                    <i class="fas fa-circle text-xs"></i>
                                @endif
                            </div>
                            <div class="ml-8">
                                <p class="font-medium text-gray-800">Selesai</p>
                                <p class="text-xs text-gray-500">
                                    @if($assignment->status == 'selesai')
                                        {{ $assignment->tanggal_diterima->format('d M Y H:i') }}
                                    @else
                                        Belum selesai
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informasi Status -->
                <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-info-circle text-pink-600"></i>
                        </div>
                        Informasi Status
                    </h3>

                    @if($assignment->status == 'ditugaskan')
                        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-info-circle text-blue-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="font-medium text-blue-800">Menunggu Penjemputan</p>
                                    <p class="text-sm text-blue-600 mt-1">
                                        Silakan menuju ke toko untuk mengambil pesanan skincare.
                                        Setelah mengambil pesanan, update status menjadi "Dijemput".
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($assignment->status == 'dijemput')
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-check-circle text-green-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="font-medium text-green-800">Pesanan Sudah Dijemput</p>
                                    <p class="text-sm text-green-600 mt-1">
                                        ✅ Kurir sudah menjemput pesanan skincare dan segera menuju alamat tujuan.
                                        Segera antar pesanan ke alamat pembeli.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($assignment->status == 'diantar')
                        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-truck text-purple-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="font-medium text-purple-800">Dalam Perjalanan</p>
                                    <p class="text-sm text-purple-600 mt-1">
                                        🚚 Pesanan skincare sedang dalam perjalanan menuju alamat tujuan.
                                        Setelah sampai, update status menjadi "Selesai" dan upload foto bukti.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @elseif($assignment->status == 'selesai')
                        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-check-double text-green-600 text-xl mt-0.5"></i>
                                <div>
                                    <p class="font-medium text-green-800">Pengiriman Selesai</p>
                                    <p class="text-sm text-green-600 mt-1">
                                        📦 Pesanan skincare telah diterima oleh pembeli.
                                        Terima kasih telah menyelesaikan pengiriman.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Foto Bukti -->
                @if($assignment->foto_bukti)
                    <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-camera text-pink-600"></i>
                            </div>
                            Foto Bukti
                        </h3>

                        <div class="photo-grid">
                            <div class="photo-item" onclick="openModal('{{ asset('storage/' . $assignment->foto_bukti) }}')">
                                <img src="{{ asset('storage/' . $assignment->foto_bukti) }}" alt="Bukti Pengiriman">
                                <div class="photo-overlay">
                                    <i class="fas fa-search-plus text-white text-2xl"></i>
                                </div>
                            </div>
                        </div>
                        @if($assignment->tanggal_diterima)
                            <p class="text-xs text-gray-500 mt-3">
                                <i class="far fa-calendar-alt mr-1"></i>
                                Diunggah: {{ $assignment->tanggal_diterima->format('d M Y H:i') }}
                            </p>
                        @endif
                    </div>
                @endif

                <!-- Catatan Kurir -->
                @if($assignment->catatan)
                    <div class="bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-sticky-note text-pink-600"></i>
                            </div>
                            Catatan
                        </h3>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-700">{{ $assignment->catatan }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Detail Produk -->
        <div class="mt-6 bg-white rounded-xl shadow-sm p-6 detail-card border border-pink-100">
            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-pink-600"></i>
                </div>
                Detail Produk Skincare
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Harga</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($assignment->pesanan->detail as $detail)
                            @php
                                $fotoProduk = null;
                                if($detail->produk && $detail->produk->foto) {
                                    $allPhotos = explode('|', $detail->produk->foto);
                                    $warnaDipesan = strtolower(trim($detail->warna));
                                    
                                    foreach($allPhotos as $p) {
                                        if(str_contains($p, ':')) {
                                            $parts = explode(':', $p);
                                            if(strtolower(trim($parts[0])) === $warnaDipesan) {
                                                $fotoProduk = $parts[1];
                                                break;
                                            }
                                        }
                                    }
                                    
                                    if (!$fotoProduk) {
                                        $first = $allPhotos[0];
                                        $fotoProduk = str_contains($first, ':') ? explode(':', $first)[1] : $first;
                                    }
                                }
                            @endphp
                            <tr class="hover:bg-pink-50/50">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        @if($fotoProduk)
                                            <div class="w-12 h-12 rounded-lg overflow-hidden bg-gray-100 cursor-pointer" onclick="openModal('{{ asset('storage/' . trim($fotoProduk)) }}')">
                                                <img src="{{ asset('storage/' . trim($fotoProduk)) }}"
                                                    alt="{{ $detail->produk->nama_produk }}" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $detail->produk->nama_produk }}</p>
                                            @if($detail->warna || $detail->ukuran)
                                                <p class="text-xs text-gray-500">
                                                    @if($detail->warna)
                                                        <span class="inline-flex items-center gap-1 mr-2">
                                                            <i class="fas fa-palette text-pink-400"></i> {{ $detail->warna }}
                                                        </span>
                                                    @endif
                                                    @if($detail->ukuran)
                                                        <span class="inline-flex items-center gap-1">
                                                            <i class="fas fa-ruler text-blue-400"></i> Ukuran: {{ $detail->ukuran }}
                                                        </span>
                                                    @endif
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-right font-medium text-gray-700">
                                    Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-3 py-1 bg-pink-100 text-pink-700 rounded-full text-xs font-medium">
                                        {{ $detail->qty }}x
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-pink-600">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-700">Total</td>
                            <td class="px-4 py-3 text-right font-bold text-pink-600">
                                Rp {{ number_format($assignment->pesanan->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div id="imageModal" class="modal">
        <span class="close-modal" onclick="closeModal()"><i class="fas fa-times"></i></span>
        <div class="zoom-controls">
            <button class="zoom-btn" onclick="zoomOut()"><i class="fas fa-search-minus"></i></button>
            <span class="zoom-level" id="zoomLevel">100%</span>
            <button class="zoom-btn" onclick="zoomIn()"><i class="fas fa-search-plus"></i></button>
            <button class="zoom-btn" onclick="resetZoom()"><i class="fas fa-sync-alt"></i></button>
        </div>
        <img class="modal-content" id="modalImage">
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    // ===== MAP INITIALIZATION WITH REAL ROUTE =====
    document.addEventListener('DOMContentLoaded', function () {
        // Ambil data lokasi dari server
        fetch('{{ route("kurir.location", $assignment->id) }}')
            .then(response => response.json())
            .then(data => {
                // Koordinat toko (contoh: Glow Beauty Store)
                const tokoLat = -6.3948;
                const tokoLng = 106.8226;
                
                // Koordinat tujuan dari response
                const tujuanLat = data.latitude;
                const tujuanLng = data.longitude;

                const map = L.map('map').setView([tokoLat, tokoLng], 13);

                // Tambahkan tile layer
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Buat icon kustom untuk toko
                const tokoIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: '<div class="marker-toko"><i class="fas fa-store text-white text-xs"></i></div>',
                    iconSize: [24, 24],
                    popupAnchor: [0, -12]
                });

                // Buat icon kustom untuk tujuan
                const tujuanIcon = L.divIcon({
                    className: 'custom-div-icon',
                    html: '<div class="marker-tujuan"><i class="fas fa-flag text-white text-xs"></i></div>',
                    iconSize: [24, 24],
                    popupAnchor: [0, -12]
                });

                // Tambahkan marker untuk toko
                const tokoMarker = L.marker([tokoLat, tokoLng], { icon: tokoIcon }).addTo(map);
                tokoMarker.bindPopup(`
                    <b style="color:#f472b6">🏪 TOKO SKINCARE</b><br>
                    <b>Glow Beauty</b><br>
                    <small>Depok, Jawa Barat</small>
                `);

                // Tambahkan marker untuk tujuan
                const tujuanMarker = L.marker([tujuanLat, tujuanLng], { icon: tujuanIcon }).addTo(map);
                tujuanMarker.bindPopup(`
                    <b style="color:#22c55e">📦 TUJUAN</b><br>
                    <b>${data.nama_penerima}</b><br>
                    <small>${data.alamat_lengkap}</small><br>
                    <small>📞 ${data.no_hp_penerima}</small>
                `);

                // Fungsi untuk mendapatkan rute dari OSRM
                async function getRoute(startLat, startLng, endLat, endLng) {
                    try {
                        const response = await fetch(`https://router.project-osrm.org/route/v1/driving/${startLng},${startLat};${endLng},${endLat}?alternatives=false&geometries=geojson&overview=full`);
                        const data = await response.json();
                        
                        if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                            // Ambil koordinat route dari geojson
                            const coordinates = data.routes[0].geometry.coordinates;
                            // OSRM mengembalikan [lng, lat], kita perlu [lat, lng] untuk Leaflet
                            return coordinates.map(coord => [coord[1], coord[0]]);
                        }
                        return null;
                    } catch (error) {
                        console.error('Error getting route:', error);
                        return null;
                    }
                }

                // Dapatkan rute dari OSRM
                getRoute(tokoLat, tokoLng, tujuanLat, tujuanLng).then(routePoints => {
                    if (routePoints && routePoints.length > 0) {
                        // Gambar garis rute utama dengan efek glow
                        L.polyline(routePoints, {
                            color: '#ec489a',
                            weight: 6,
                            opacity: 0.8,
                            lineCap: 'round'
                        }).addTo(map);

                        // Tambahkan garis putus-putus sebagai efek
                        L.polyline(routePoints, {
                            color: '#f9a8d4',
                            weight: 3,
                            opacity: 0.4,
                            dashArray: '10, 10',
                            lineCap: 'round'
                        }).addTo(map);

                        // Sesuaikan bounds agar semua marker dan rute terlihat
                        const bounds = L.latLngBounds(routePoints);
                        map.fitBounds(bounds, { padding: [50, 50] });

                        // Jika status sudah dijemput atau diantar, tambahkan marker kurir
                        @if(in_array($assignment->status, ['dijemput', 'diantar']))
                            // Hitung posisi kurir berdasarkan progress di sepanjang rute
                            let progress = 0;
                            @if($assignment->status == 'dijemput')
                                progress = 30;
                            @elseif($assignment->status == 'diantar')
                                progress = 70;
                            @elseif($assignment->status == 'selesai')
                                progress = 100;
                            @endif

                            // Hitung posisi kurir berdasarkan progress di sepanjang rute
                            const totalPoints = routePoints.length;
                            const pointIndex = Math.floor((progress / 100) * (totalPoints - 1));
                            
                            let kurirLat, kurirLng;
                            if (pointIndex < totalPoints - 1) {
                                const point1 = routePoints[pointIndex];
                                const point2 = routePoints[pointIndex + 1];
                                const segmentProgress = (progress / 100) * (totalPoints - 1) - pointIndex;
                                
                                kurirLat = point1[0] + (point2[0] - point1[0]) * segmentProgress;
                                kurirLng = point1[1] + (point2[1] - point1[1]) * segmentProgress;
                            } else {
                                kurirLat = routePoints[totalPoints - 1][0];
                                kurirLng = routePoints[totalPoints - 1][1];
                            }

                            // Buat icon kurir
                            const kurirIcon = L.divIcon({
                                className: 'custom-div-icon',
                                html: '<div class="marker-kurir"><i class="fas fa-motorcycle text-white text-xs"></i></div>',
                                iconSize: [30, 30],
                                popupAnchor: [0, -15]
                            });

                            // Tambahkan marker kurir
                            const kurirMarker = L.marker([kurirLat, kurirLng], { icon: kurirIcon }).addTo(map);
                            
                            let statusText = '';
                            @if($assignment->status == 'dijemput')
                                statusText = 'Menjemput pesanan skincare';
                            @elseif($assignment->status == 'diantar')
                                statusText = 'Mengantar pesanan skincare';
                            @endif

                            kurirMarker.bindPopup(`
                                <b style="color:#ec489a">🚚 KURIR</b><br>
                                <b>{{ $assignment->kurir->name }}</b><br>
                                <small>Status: ${statusText}</small><br>
                                <small>Progress: ${progress}%</small>
                            `);
                        @endif
                    } else {
                        // Fallback ke garis lurus jika tidak ada rute
                        const latlngs = [
                            [tokoLat, tokoLng],
                            [tujuanLat, tujuanLng]
                        ];
                        
                        L.polyline(latlngs, {
                            color: '#ec489a',
                            weight: 6,
                            opacity: 0.8,
                            dashArray: '10, 10',
                            lineCap: 'round'
                        }).addTo(map);

                        const bounds = L.latLngBounds(latlngs);
                        map.fitBounds(bounds, { padding: [50, 50] });
                    }
                });

                // Buka popup tujuan setelah semua selesai
                setTimeout(() => {
                    tujuanMarker.openPopup();
                }, 1000);
            })
            .catch(error => {
                console.error('Error loading map:', error);
                document.getElementById('map').innerHTML = '<p class="text-center text-gray-500 py-4">Gagal memuat peta</p>';
            });
    });
</script>
</body>

</html>