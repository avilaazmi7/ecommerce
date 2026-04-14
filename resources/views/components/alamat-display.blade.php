{{-- resources/views/components/alamat-display.blade.php --}}
@props(['alamat'])

@php
    $alamatLengkap = $alamat->alamat_lengkap ?? '-';
    $uniqueIdAlamat = 'alamat_' . ($alamat->id ?? rand(1, 9999));
    $batasKarakter = 35; // Potong setelah 35 karakter → "jalan masjid darutaqqwa RT 04/ RW 06"
    $isLongAlamat = strlen($alamatLengkap) > $batasKarakter && $alamatLengkap !== '-';
    $alamatPendek = $isLongAlamat ? substr($alamatLengkap, 0, $batasKarakter) . '...' : $alamatLengkap;
@endphp

<div class="bg-orange-50 rounded-xl p-4 border border-orange-200 w-full overflow-hidden hover:shadow-md transition-shadow">
    <div class="flex items-start gap-3">
        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
            <i class="fas fa-home text-orange-500 text-sm"></i>
        </div>
        <div class="flex-1 min-w-0">
            <div class="flex items-center gap-2 flex-wrap">
                <p class="font-semibold text-gray-800 break-words">{{ $alamat->nama_penerima }}</p>
                <span class="text-gray-400 text-sm whitespace-nowrap">{{ $alamat->no_hp }}</span>
                @if($alamat->alamat_utama)
                    <span class="px-2 py-0.5 bg-orange-500 text-white text-xs rounded-full font-medium whitespace-nowrap">Utama</span>
                @endif
            </div>

            <!-- Alamat dengan fitur baca selengkapnya -->
            <div class="mt-1">
                @if($alamatLengkap !== '-')
                    {{-- Versi pendek --}}
                    <p id="alamat-pendek-{{ $uniqueIdAlamat }}"
                       class="text-sm text-gray-600 break-words {{ $isLongAlamat ? '' : 'hidden' }}">
                        {{ $alamatPendek }}
                    </p>
                    {{-- Versi lengkap --}}
                    <p id="alamat-lengkap-{{ $uniqueIdAlamat }}"
                       class="text-sm text-gray-600 break-words whitespace-normal {{ $isLongAlamat ? 'hidden' : '' }}"
                       style="word-break: break-word; overflow-wrap: break-word;">
                        {{ $alamatLengkap }}
                    </p>
                    @if($isLongAlamat)
                        <button onclick="toggleAlamatLengkap('{{ $uniqueIdAlamat }}', this)"
                                class="mt-1 text-xs font-semibold text-orange-500 hover:text-orange-600 flex items-center gap-1 transition-colors">
                            <i id="icon-alamat-{{ $uniqueIdAlamat }}" class="fas fa-chevron-down text-[10px]"></i>
                            <span id="btn-alamat-{{ $uniqueIdAlamat }}">Baca selengkapnya</span>
                        </button>
                    @endif
                @else
                    <p class="text-sm text-gray-400">Alamat lengkap tidak tersedia</p>
                @endif
            </div>

            <!-- Detail wilayah -->
            <p class="text-xs text-gray-400 mt-1 break-words whitespace-normal">
                {{ $alamat->village?->name }}, {{ $alamat->district?->name }},
                {{ $alamat->city?->name }}, {{ $alamat->province?->name }}
                @if($alamat->kode_pos) – {{ $alamat->kode_pos }} @endif
            </p>
        </div>
    </div>
</div>

<script>
function toggleAlamatLengkap(id, btn) {
    const pendekEl = document.getElementById(`alamat-pendek-${id}`);
    const lengkapEl = document.getElementById(`alamat-lengkap-${id}`);
    const iconEl   = document.getElementById(`icon-alamat-${id}`);
    const btnText  = document.getElementById(`btn-alamat-${id}`);

    if (!pendekEl || !lengkapEl) return;

    const isExpanded = pendekEl.classList.contains('hidden');

    if (isExpanded) {
        // Sembunyikan → tampilkan versi pendek
        pendekEl.classList.remove('hidden');
        lengkapEl.classList.add('hidden');
        iconEl?.classList.replace('fa-chevron-up', 'fa-chevron-down');
        if (btnText) btnText.textContent = 'Baca selengkapnya';
    } else {
        // Tampilkan lengkap
        pendekEl.classList.add('hidden');
        lengkapEl.classList.remove('hidden');
        iconEl?.classList.replace('fa-chevron-down', 'fa-chevron-up');
        if (btnText) btnText.textContent = 'Sembunyikan';
    }
}
</script>