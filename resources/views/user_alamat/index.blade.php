<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alamat - Raja Futsal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen py-8">

<div class="max-w-2xl mx-auto px-4">

    {{-- Flash --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 rounded-lg flex items-center gap-2">
            <i class="fas fa-check-circle text-green-500"></i>
            <p class="text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

        {{-- Header --}}
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 p-6 text-white flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Daftar Alamat</h2>
                <p class="text-orange-100 text-sm">Kelola alamat pengiriman kamu</p>
            </div>
            <a href="{{ route('user-alamat.create') }}"
               class="bg-white text-orange-500 px-4 py-2 rounded-xl font-semibold text-sm hover:bg-orange-50 transition-colors flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah
            </a>
        </div>

        <div class="p-6 space-y-4">
            @forelse($alamat as $item)
                <div class="border-2 border-gray-200 rounded-xl p-4 relative hover:border-orange-300 transition-colors">
                    @if($item->alamat_utama)
                        <span class="absolute top-3 right-3 px-2 py-0.5 bg-orange-500 text-white text-xs rounded-full font-medium">Utama</span>
                    @endif

                    <div class="flex items-start gap-3 pr-16">
                        <div class="w-9 h-9 bg-orange-50 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-home text-orange-400 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $item->nama_penerima }}</p>
                            <p class="text-sm text-gray-500">{{ $item->no_hp }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $item->alamat_lengkap }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $item->village?->name }}, {{ $item->district?->name }},
                                {{ $item->city?->name }}, {{ $item->province?->name }}
                                @if($item->kode_pos) – {{ $item->kode_pos }} @endif
                            </p>

                            {{-- Aksi --}}
                            <div class="flex gap-3 mt-3">
                                <a href="{{ route('user-alamat.edit', $item->ID) }}"
                                   class="text-xs text-orange-500 font-semibold hover:text-orange-700 flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('user-alamat.destroy', $item->ID) }}" method="POST"
                                      onsubmit="return confirm('Hapus alamat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-xs text-red-400 font-semibold hover:text-red-600 flex items-center gap-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-10">
                    <i class="fas fa-map-marker-alt text-gray-300 text-4xl mb-3"></i>
                    <p class="text-gray-500 font-medium">Belum ada alamat tersimpan</p>
                    <a href="{{ route('user-alamat.create') }}"
                       class="mt-3 inline-flex items-center gap-2 bg-orange-500 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-orange-600">
                        <i class="fas fa-plus"></i> Tambah Alamat
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <div class="flex justify-center mt-6">
        <a href="{{ route('dashboard') }}"
           class="inline-flex items-center gap-2 border-2 border-gray-300 text-gray-600 bg-white px-6 py-3 rounded-xl font-semibold hover:border-gray-400 transition-all">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

</body>
</html>