<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori - Glow Beauty</title>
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

        .form-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .form-card:hover {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .input-focus:focus {
            border-color: #f472b6;
            box-shadow: 0 0 0 3px rgba(244, 114, 182, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #f472b6 0%, #ec489a 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 114, 182, 0.3);
        }

        .btn-secondary {
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #f3f4f6;
            transform: translateY(-2px);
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

        .badge-pink {
            background: linear-gradient(135deg, #f9a8d4 0%, #f472b6 100%);
            color: white;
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
    <div class="p-6">
    <!-- HEADER TAMBAH KATEGORI BARU -->
    <div class="relative mb-8 bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 rounded-2xl p-6 text-white shadow-lg overflow-hidden w-full">
        <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
            <i class="fas fa-tags text-8xl absolute top-10 right-10"></i>
            <i class="fas fa-plus-circle text-7xl absolute bottom-0 right-32"></i>
            <i class="fas fa-folder-open text-6xl absolute top-20 right-48"></i>
        </div>
        <div class="relative flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center">
                        <i class="fas fa-plus-circle text-white text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold flex items-center gap-2">
                        Tambah Kategori Baru
                    </h2>
                </div>
                <p class="text-pink-100">Buat kategori skincare baru untuk mengorganisir produk Anda</p>
            </div>
        </div>
    </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- FORM -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden form-card">
                    <div class="px-6 py-4 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-plus text-pink-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Form Tambah Kategori</h3>
                                <p class="text-sm text-gray-500">Isi data kategori skincare di bawah ini</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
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

                        <form action="{{ route('kategori.store') }}" method="POST" class="space-y-6">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Kategori <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-folder text-pink-400"></i>
                                    </div>
                                    <input type="text" name="nama"
                                           value="{{ old('nama') }}"
                                           placeholder="Masukkan nama kategori skincare"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none">
                                </div>
                                <p class="text-xs text-gray-400 mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Contoh: Face Wash, Moisturizer, Serum, Sunscreen, dll.
                                </p>
                            </div>

                            <div class="pt-6 border-t border-pink-100">
                                <div class="flex gap-3">
                                    <button type="submit"
                                            class="btn-primary text-white px-6 py-3 rounded-lg font-semibold flex items-center gap-2">
                                        <i class="fas fa-save"></i> Simpan
                                    </button>

                                    <a href="{{ route('kategori.index') }}"
                                       class="btn-secondary px-6 py-3 rounded-lg border border-pink-200 font-semibold hover:bg-pink-50 transition">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- INFO -->
            <div>
                <div class="bg-white rounded-xl shadow-lg border border-pink-100 p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-info-circle text-pink-600"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Tips Kategori Skincare</h3>
                    </div>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li class="flex gap-2">
                            <i class="fas fa-check-circle text-pink-500 mt-1"></i>
                            Gunakan nama yang sesuai dengan jenis produk skincare
                        </li>
                        <li class="flex gap-2">
                            <i class="fas fa-check-circle text-pink-500 mt-1"></i>
                            Hindari nama yang terlalu mirip dengan kategori lain
                        </li>
                        <li class="flex gap-2">
                            <i class="fas fa-check-circle text-pink-500 mt-1"></i>
                            Maksimal 50 karakter
                        </li>
                        <li class="flex gap-2">
                            <i class="fas fa-check-circle text-pink-500 mt-1"></i>
                            Kategori yang jelas membantu pelanggan menemukan produk
                        </li>
                    </ul>
                    
                    <div class="mt-6 pt-4 border-t border-pink-100">
                        <div class="bg-pink-50 rounded-lg p-3">
                            <p class="text-xs text-pink-600 flex items-center gap-1">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="ml-2 text-gray-600">Kategori yang terorganisir meningkatkan penjualan hingga 30%</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("hidden");
        }

        // Klik luar dropdown → tutup
        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById("dropdownMenu");

            if (!e.target.closest('.relative') && dropdown && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add("hidden");
            }
        });

        // Auto-focus pada input
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.querySelector('input[name="nama"]');
            if (nameInput) {
                nameInput.focus();
            }
        });
    </script>
</body>
</html>