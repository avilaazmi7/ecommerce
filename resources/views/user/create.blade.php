<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Admin - Glow Beauty</title>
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

        .password-toggle {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .password-toggle:hover {
            background-color: #e2e8f0;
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
        <!-- HEADER CARD - TAMBAH PENGGUNA BARU -->
        <div class="relative mb-8 overflow-hidden rounded-2xl bg-gradient-to-r from-pink-400 via-pink-500 to-pink-600 p-6 text-white shadow-xl w-full">
            {{-- Background Decorations --}}
            <div class="absolute top-0 right-0 w-64 h-64 opacity-10">
                <i class="fas fa-user-plus text-8xl absolute top-10 right-10"></i>
                <i class="fas fa-users text-7xl absolute bottom-0 right-32"></i>
                <i class="fas fa-user-check text-6xl absolute top-20 right-48"></i>
                <i class="fas fa-spa text-7xl absolute bottom-10 left-10"></i>
            </div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-5 rounded-full -ml-16 -mb-16"></div>
            
            <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-inner border border-white/30">
                        <i class="fas fa-user-plus text-white text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-white">Tambah Pengguna Skincare Baru 👤</h2>
                        <p class="text-pink-100 text-sm">Buat akun baru untuk penjual skincare, kurir, atau pengguna biasa</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FORM CARD -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- FORM -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden form-card">
                    <!-- FORM HEADER -->
                    <div class="px-6 py-4 border-b border-pink-100 bg-gradient-to-r from-pink-50 to-white">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-pink-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-user-plus text-pink-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800">Form Tambah Penjual Skincare</h3>
                                <p class="text-sm text-gray-500">Isi data penjual skincare baru di bawah ini</p>
                            </div>
                        </div>
                    </div>

                    <!-- FORM CONTENT -->
                    <div class="p-6">
                        <!-- ERROR MESSAGES -->
                        @if ($errors->any())
                            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg">
                                <div class="flex items-center">
                                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mr-3"></i>
                                    <div>
                                        <p class="font-medium text-red-800">Perhatian!</p>
                                        <ul class="mt-2 text-red-700 text-sm list-disc list-inside">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- FORM -->
                        <form action="{{ route('user.store') }}" method="POST" autocomplete="off" class="space-y-6">                            
                            @csrf

                            <!-- NAMA FIELD -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nama Lengkap
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-user text-pink-400"></i>
                                    </div>
                                    <input type="text"
                                    name="name"                                     
                                    required
                                           placeholder="Masukkan nama lengkap"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition"
                                           value="{{ old('nama') }}">
                                </div>
                            </div>

                            <!-- EMAIL FIELD -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Email
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-envelope text-pink-400"></i>
                                    </div>
                                    <input type="email"
                                        name="email"
                                        autocomplete="off"
                                        placeholder="contoh@email.com"
                                        class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                                </div>
                            </div>

                            <!-- PHONE FIELD -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Nomor HP
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-phone text-pink-400"></i>
                                    </div>
                                    <input type="text"
                                           name="no_hp"
                                           required
                                           placeholder="0812-3456-7890"
                                           class="w-full pl-10 pr-4 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition"
                                           value="{{ old('no_hp') }}">
                                </div>
                            </div>

                            <!-- PASSWORD FIELD -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Password
                                    <span class="text-red-500 ml-1">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-lock text-pink-400"></i>
                                    </div>
                                    <input type="password"
                                        name="password"
                                        id="password"
                                        autocomplete="new-password"
                                        placeholder="Minimal 8 karakter"
                                        class="w-full pl-10 pr-12 py-3 border border-pink-200 rounded-lg input-focus focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <button type="button"
                                                onclick="togglePassword()"
                                                class="password-toggle p-1 rounded">
                                            <i class="fas fa-eye text-gray-500" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1 text-pink-400"></i>
                                    Password harus mengandung minimal 8 karakter
                                </p>
                            </div>

                            <!-- FORM ACTIONS -->
                            <div class="pt-6 border-t border-pink-100">
                                <div class="flex flex-col sm:flex-row gap-3">
                                    <button type="submit"
                                            class="btn-primary text-white px-6 py-3 rounded-lg font-semibold flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                                        <i class="fas fa-user-plus"></i>
                                        Tambah Penjual Skincare
                                    </button>

                                    <a href="{{ route('user.index') }}"
                                       class="btn-secondary px-6 py-3 rounded-lg font-semibold border border-pink-200 text-gray-700 flex items-center justify-center gap-2 hover:bg-pink-50 transition">
                                        Batal
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR INFO -->
            <div class="lg:col-span-1">
                <!-- INFO CARD -->
                <div class="bg-white rounded-xl shadow-lg border border-pink-100 p-6 mb-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <h3 class="font-bold text-gray-800">Tips Menambahkan Penjual Skincare</h3>
                    </div>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                            <span class="text-sm text-gray-600">Pastikan email belum terdaftar sebelumnya</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                            <span class="text-sm text-gray-600">Gunakan password yang kuat dan unik</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                            <span class="text-sm text-gray-600">Verifikasi nomor HP yang valid</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <i class="fas fa-check-circle text-green-500 mt-0.5"></i>
                            <span class="text-sm text-gray-600">Role akan otomatis menjadi Penjual</span>
                        </li>
                    </ul>
                </div>

                <!-- ROLE INFO CARD -->
                <div class="bg-gradient-to-r from-pink-50 to-pink-100 rounded-xl shadow-sm border border-pink-200 p-5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-pink-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user-shield text-pink-700"></i>
                        </div>
                        <div>
                            <p class="text-xs text-pink-600 font-medium">Role yang akan diberikan</p>
                            <p class="font-bold text-pink-800 text-lg">PENJUAL SKINCARE</p>
                            <p class="text-xs text-pink-600 mt-1">Akses penuh ke seluruh sistem penjualan skincare</p>
                        </div>
                    </div>
                </div>
                
                <!-- QUICK TIPS CARD -->
                <div class="mt-4 bg-white rounded-xl shadow-sm border border-pink-100 p-5">
                    <div class="flex items-center gap-2 mb-3">
                        <i class="fas fa-lightbulb text-pink-500"></i>
                        <h4 class="font-semibold text-gray-800 text-sm">Tips Password</h4>
                    </div>
                    <ul class="space-y-2 text-xs text-gray-600">
                        <li class="flex items-center gap-2">
                            <i class="fas fa-key text-pink-400 text-xs"></i>
                            <span>Kombinasikan huruf besar & kecil</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-hashtag text-pink-400 text-xs"></i>
                            <span>Tambahkan angka dan simbol</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fas fa-calendar text-pink-400 text-xs"></i>
                            <span>Ganti password secara berkala</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDropdown() {
            document.getElementById("dropdownMenu").classList.toggle("hidden");
        }

        window.addEventListener('click', function(e) {
            const dropdown = document.getElementById("dropdownMenu");
            if (!e.target.closest('.relative') && dropdown && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add("hidden");
            }
        });

        function togglePassword() {
            const password = document.getElementById("password");
            const icon = document.getElementById("toggleIcon");

            if (password.type === "password") {
                password.type = "text";
                icon.classList.remove("fa-eye");
                icon.classList.add("fa-eye-slash");
            } else {
                password.type = "password";
                icon.classList.remove("fa-eye-slash");
                icon.classList.add("fa-eye");
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const firstInput = document.querySelector('input[name="name"]');
            if (firstInput) {
                firstInput.focus();
            }
        });
    </script>
</body>
</html>