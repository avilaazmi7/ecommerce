<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Glow Beauty</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .bg-gradient-pink {
            background: linear-gradient(135deg, #fdf2f8 0%, #fff1f3 100%);
        }
    </style>
</head>

<body class="bg-gradient-pink min-h-screen py-10 px-4">

<div class="max-w-lg mx-auto bg-white shadow-2xl rounded-3xl p-8 border-t-4 border-pink-400">

    <!-- HEADER -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-pink-100 rounded-full mb-4">
            <i class="fa-solid fa-user-pen text-4xl text-pink-500"></i>
        </div>
        <h1 class="text-2xl font-bold text-gray-800">Edit Profil Saya</h1>
        <p class="text-gray-500 text-sm flex items-center justify-center gap-1">
            <i class="fa-regular fa-pen-to-square text-pink-500"></i>
            Update data akun kamu
        </p>
    </div>

    <!-- SUCCESS ALERT -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start gap-3 shadow-sm">
        <i class="fa-regular fa-circle-check text-green-600 text-xl mt-0.5"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- ERROR ALERT -->
    @if ($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm">
        <div class="flex items-start gap-3">
            <i class="fa-regular fa-circle-exclamation text-red-600 text-xl mt-0.5"></i>
            <div>
                <strong>Oops! Ada kesalahan:</strong>
                <ul class="list-disc list-inside mt-2 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    <!-- FORM -->
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

        <!-- NAMA -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                <i class="fa-regular fa-user mr-1 text-pink-500"></i> Nama
            </label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                placeholder="Masukkan nama lengkap">
        </div>

        <!-- EMAIL -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                <i class="fa-regular fa-envelope mr-1 text-pink-500"></i> Email
            </label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                placeholder="contoh@email.com">
        </div>

        <!-- NO HP -->
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                <i class="fa-solid fa-phone mr-1 text-pink-500"></i> No HP
            </label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                placeholder="08xxxxxxxxxx">
        </div>

        <!-- PASSWORD BARU -->
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-1">
                <i class="fa-solid fa-lock mr-1 text-pink-500"></i> Password Baru
                <span class="text-gray-400 text-xs">(Opsional)</span>
            </label>
            <input type="password" name="password"
                class="w-full border border-pink-200 rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:border-transparent transition-all"
                placeholder="Kosongkan jika tidak ingin mengganti">
        </div>

        <!-- TOMBOL -->
        <div class="flex gap-4 mt-8">
            <button type="submit"
                class="flex-1 bg-gradient-to-r from-pink-400 to-pink-500 hover:from-pink-500 hover:to-pink-600 text-white font-semibold py-3 px-6 rounded-xl transition transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                <i class="fas fa-save"></i>
                Simpan Perubahan
            </button>

            <a href="{{ session('profile_back_url', route('produk.index')) }}"
               class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition transform hover:scale-105 flex items-center justify-center gap-2">
                <i class="fas fa-times"></i>
                Batal
            </a>
        </div>
    </form>
</div>

</body>
</html>