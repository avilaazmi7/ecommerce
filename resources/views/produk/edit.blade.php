@auth
@if(auth()->user()->role === 'penjual')

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - Glow Beauty</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Poppins', 'Inter', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #f472b6 0%, #ec489a 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 114, 182, 0.3);
        }

        .btn-outline {
            transition: all 0.3s ease;
        }

        .btn-outline:hover {
            background-color: #f3f4f6;
            transform: translateY(-2px);
        }

        .btn-outline-pink {
            transition: all 0.3s ease;
            border-color: #f472b6;
            color: #f472b6;
        }

        .btn-outline-pink:hover {
            background-color: #fef2f8;
            color: #ec489a;
            transform: translateY(-2px);
            border-color: #ec489a;
        }

        .input-focus:focus {
            border-color: #f472b6;
            box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.1);
        }

        .form-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            transition: all 0.2s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        .nav-link:hover {
            background-color: #fef2f8;
            color: #ec489a;
        }

        .active-nav {
            background-color: #fef2f8;
            color: #ec489a;
            font-weight: 600;
        }

        .variant-item {
            transition: all 0.3s ease;
            border-left: 4px solid #f472b6;
        }

        .size-badge {
            background-color: #fef2f8;
            color: #9a3412;
            border: 1px solid #fbcfe8;
        }

        /* Full width container */
        .full-width {
            max-width: 100% !important;
            width: 100%;
            padding-left: 2rem;
            padding-right: 2rem;
        }

        @media (min-width: 1536px) {
            .full-width {
                padding-left: 4rem;
                padding-right: 4rem;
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
    <!-- ========== KONTEN UTAMA ========== -->
    <div class="full-width p-6">
        <!-- HEADER EDIT PRODUK -->
        <div class="relative mb-8 bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg overflow-hidden w-full">
            <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
                <i class="fas fa-spa text-8xl absolute top-10 right-10"></i>
                <i class="fas fa-leaf text-7xl absolute bottom-0 right-32"></i>
                <i class="fas fa-fill-drip text-6xl absolute top-20 right-48"></i>
            </div>
            <div class="relative flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                            <i class="fas fa-edit text-white text-2xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold flex items-center gap-2">
                            Edit Produk Skincare
                        </h2>
                    </div>
                    <p class="text-pink-100">Memperbarui informasi produk skincare <span class="font-semibold">{{ $produk->nama_produk }}</span></p>
                </div>
                <div class="flex-shrink-0 flex items-center gap-3">
                    <span class="bg-white/20 backdrop-blur-sm px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2">
                        <i class="fas fa-box"></i> ID Produk: #{{ $produk->id }}
                    </span>
                </div>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="w-full">
            <div class="bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden form-card">
                <!-- FORM HEADER -->
                <div class="px-6 py-4 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-edit text-pink-600"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Form Edit Produk Skincare</h3>
                            <p class="text-sm text-gray-500">Perbarui data produk skincare di bawah ini</p>
                        </div>
                    </div>
                </div>

                <!-- FORM CONTENT -->
                <div class="p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 bg-pink-50 border-l-4 border-pink-500 rounded-r-lg">
                            <div class="flex items-center">
                                <i class="fas fa-exclamation-triangle text-pink-500 text-xl mr-3"></i>
                                <div>
                                    <p class="font-medium text-pink-800">Perhatian!</p>
                                    <ul class="mt-2 text-pink-700 text-sm list-disc list-inside">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('produk.update', $produk->id) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-6">

                        @csrf
                        @method('PUT')

                        <!-- KATEGORI -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-folder text-pink-500 mr-2"></i>Kategori Skincare <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tag text-gray-400"></i>
                                </div>
                                <select name="kategori_id" class="w-full pl-10 pr-10 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none appearance-none bg-white" required>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->ID }}"
                                            {{ $produk->kategori_id == $k->ID ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400"></i>
                                </div>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Kategori yang sesuai dengan jenis produk skincare</p>
                        </div>

                        <!-- NAMA PRODUK -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-box text-pink-500 mr-2"></i>Nama Produk Skincare <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tag text-gray-400"></i>
                                </div>
                                <input type="text" name="nama_produk"
                                       value="{{ old('nama_produk', $produk->nama_produk) }}"
                                       placeholder="Masukkan nama produk skincare"
                                       class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none"
                                       required>
                            </div>
                        </div>

                        <!-- DESKRIPSI -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-align-left text-pink-500 mr-2"></i>Deskripsi Produk
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 pointer-events-none">
                                    <i class="fas fa-pencil-alt text-gray-400"></i>
                                </div>
                                <textarea name="deskripsi" rows="4"
                                          placeholder="Masukkan deskripsi produk skincare (bahan aktif, manfaat, cara penggunaan)"
                                          class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Deskripsikan produk skincare Anda secara detail</p>
                        </div>

                        <!-- HARGA, STOK, BERAT -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-money-bill-wave text-pink-500 mr-2"></i>Harga <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-400">Rp</span>
                                    </div>
                                    <input type="number" name="harga"
                                           value="{{ old('harga', $produk->harga) }}"
                                           placeholder="0"
                                           class="w-full pl-12 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none"
                                           required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-cubes text-pink-500 mr-2"></i>Stok <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-boxes text-gray-400"></i>
                                    </div>
                                    <input type="number" name="stok"
                                           value="{{ old('stok', $produk->stok) }}"
                                           placeholder="0"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none"
                                           required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-weight-hanging text-pink-500 mr-2"></i>Berat (gram)
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-weight text-gray-400"></i>
                                    </div>
                                    <input type="number" name="berat"
                                           value="{{ old('berat', $produk->berat) }}"
                                           placeholder="0"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none">
                                </div>
                                <p class="mt-1 text-xs text-gray-500">Berat produk untuk perhitungan ongkos kirim</p>
                            </div>
                        </div>

                        <!-- UKURAN PRODUK -->
                        <div class="bg-pink-50 p-5 rounded-lg border border-pink-200">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-ruler text-pink-500 mr-2"></i>Ukuran Produk
                            </label>

                            <div class="flex gap-2">
                                <div class="relative flex-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-ruler-combined text-gray-400"></i>
                                    </div>
                                    <input type="text" id="ukuranInput"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none"
                                           placeholder="Contoh: 15ml, 30ml, 50ml, 100ml">
                                </div>
                                <button type="button" onclick="addUkuran()"
                                    class="btn-primary text-white px-6 py-3 rounded-lg font-medium flex items-center gap-2">
                                    <i class="fas fa-plus"></i>
                                    Tambah
                                </button>
                            </div>

                            <div id="ukuranList" class="flex gap-2 flex-wrap mt-3">
                                @if($produk->ukuran)
                                    @foreach(explode(',', $produk->ukuran) as $u)
                                        @if(trim($u))
                                        <span class="inline-flex items-center gap-2 bg-pink-100 text-pink-800 px-4 py-2 rounded-full text-sm font-medium border border-pink-300">
                                            <i class="fas fa-tag text-pink-600 text-xs"></i>
                                            {{ trim($u) }}
                                            <input type="hidden" name="ukuran[]" value="{{ trim($u) }}">
                                            <span onclick="this.parentElement.remove()" class="cursor-pointer hover:text-red-600 transition-colors">
                                                <i class="fas fa-times-circle"></i>
                                            </span>
                                        </span>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                            <p class="mt-2 text-xs text-gray-600">
                                <i class="fas fa-info-circle"></i> Klik ✖ untuk menghapus ukuran
                            </p>
                        </div>

                        <!-- VARIAN WARNA & FOTO -->
                        <div class="bg-white border border-pink-200 rounded-lg p-5">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">
                                <i class="fas fa-palette text-pink-500 mr-2"></i>Warna & Foto Produk
                            </label>

                            <div id="variantContainer" class="space-y-4 mb-4"></div>

                            <button type="button" onclick="addVariant()"
                                class="inline-flex items-center gap-2 border-2 border-pink-500 text-pink-600 text-sm font-medium px-5 py-2.5 rounded-lg bg-white hover:bg-pink-50 hover:text-pink-700 transition-all hover:transform hover:-translate-y-1">
                                <i class="fas fa-plus-circle"></i>
                                Tambah Varian Warna & Foto
                            </button>
                            <p class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i> Foto lama akan tetap tersimpan
                            </p>
                        </div>

                        <!-- BUTTONS -->
                        <div class="flex justify-center gap-4 pt-6 border-t border-pink-100">
                            <button type="submit"
                                    class="btn-primary text-white px-8 py-3 rounded-lg font-semibold flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Update Produk
                            </button>

                            <a href="{{ route('produk.index') }}"
                               class="btn-outline px-8 py-3 rounded-lg border border-pink-300 font-semibold flex items-center gap-2 hover:bg-pink-50 transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let variantIndex = 0;

        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("hidden");
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById("dropdownMenu");
            if (!e.target.closest('.relative') && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add("hidden");
            }
        });

        function addVariant() {
            const container = document.getElementById('variantContainer');
            const variantHtml = `
                <div class="variant-item border border-pink-200 rounded-lg p-5 relative bg-white shadow-sm">
                    <button type="button" onclick="this.parentElement.remove()"
                        class="absolute top-3 right-3 w-8 h-8 bg-red-100 text-red-600 rounded-full hover:bg-red-200 flex items-center justify-center transition-all">
                        <i class="fas fa-times text-sm"></i>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-palette text-pink-500 mr-2"></i>Warna
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-droplet text-gray-400"></i>
                                </div>
                                <input type="text" name="warna[${variantIndex}]"
                                    placeholder="Contoh: Putih, Pink, Gold, Rose Gold"
                                    class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-camera text-pink-500 mr-2"></i>Foto
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-images text-gray-400"></i>
                                </div>
                                <input type="file" name="foto[${variantIndex}][]"
                                    class="w-full pl-10 pr-4 py-2.5 border border-pink-200 rounded-lg input-focus focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-pink-50 file:text-pink-700 hover:file:bg-pink-100"
                                    multiple>
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Bisa pilih lebih dari 1 foto (Ctrl + klik)</p>
                        </div>
                    </div>

                    <div class="mt-3 text-xs text-pink-500">
                        <i class="fas fa-info-circle"></i> Foto lama akan tetap tersimpan
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', variantHtml);
            variantIndex++;
        }

        function addUkuran() {
            const input = document.getElementById('ukuranInput');
            if (!input.value.trim()) {
                alert('Silakan masukkan ukuran produk terlebih dahulu');
                return;
            }

            const list = document.getElementById('ukuranList');

            const existingSizes = Array.from(list.querySelectorAll('input[name="ukuran[]"]')).map(el => el.value);
            if (existingSizes.includes(input.value.trim())) {
                alert('Ukuran sudah ada!');
                return;
            }

            const ukuranHtml = `
                <span class="inline-flex items-center gap-2 bg-pink-100 text-pink-800 px-4 py-2 rounded-full text-sm font-medium border border-pink-300">
                    <i class="fas fa-tag text-pink-600 text-xs"></i>
                    ${input.value.trim()}
                    <input type="hidden" name="ukuran[]" value="${input.value.trim()}">
                    <span onclick="this.parentElement.remove()" class="cursor-pointer hover:text-red-600 transition-colors">
                        <i class="fas fa-times-circle"></i>
                    </span>
                </span>
            `;
            list.insertAdjacentHTML('beforeend', ukuranHtml);
            input.value = '';
            input.focus();
        }

        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.querySelector('input[name="nama_produk"]');
            if (nameInput) nameInput.focus();
        });
    </script>
</body>
</html>
@endif
@endauth