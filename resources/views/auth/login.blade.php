<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - The Nice Park Rumpin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-emerald-50 to-teal-100 min-h-screen flex flex-col justify-center items-center px-4">
    <div class="mb-4 text-center">
        <a href="{{ route('home') }}" class="text-2xl font-extrabold text-emerald-800">🌿 The Nice Park Rumpin</a>
        <p class="text-xs text-emerald-700 mt-1">Sistem Pemesanan Tiket & Paket Edukasi</p>
    </div>

    <div class="w-full max-w-md bg-white p-6 rounded-2xl shadow-md border border-emerald-100">
        <h2 class="text-xl font-bold text-gray-800 mb-4 text-center">Masuk ke Akun Anda</h2>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" name="password" required
                    class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            </div>

            <button type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                Masuk
            </button>

            <p class="text-center text-xs text-gray-600 pt-2">
                Belum punya akun? <a href="{{ route('register') }}"
                    class="text-emerald-700 font-semibold hover:underline">Daftar sekarang</a>
            </p>
        </form>
    </div>

    <a href="{{ route('home') }}" class="mt-4 text-xs text-gray-600 hover:text-emerald-700 underline">← Kembali ke
        Beranda</a>
</body>

</html>