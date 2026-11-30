<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'The Nice Park Rumpin') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-emerald-50 to-teal-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <div class="mb-4 text-center">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-2xl font-extrabold text-emerald-800">
                <span>🌿 The Nice Park Rumpin</span>
            </a>
            <p class="text-xs text-emerald-700 mt-1">Sistem Pemesanan Tiket & Paket Edukasi</p>
        </div>

        <div
            class="w-full sm:max-w-md mt-2 px-6 py-6 bg-white shadow-md border border-emerald-100 overflow-hidden sm:rounded-2xl">
            {{ $slot }}
        </div>

        <div class="mt-4">
            <a href="{{ route('home') }}" class="text-xs text-gray-600 hover:text-emerald-700 underline">← Kembali ke
                Beranda</a>
        </div>
    </div>
</body>

</html>