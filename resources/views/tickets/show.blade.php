<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $ticket->name }} - The Nice Park Rumpin</title>
    <script src="https://tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 h-16 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-lg text-emerald-700">← Kembali ke Katalog</a>
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                    class="text-sm font-semibold text-emerald-700">Dashboard</a>
            @endauth
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow-sm border p-8 space-y-6">
            <div>
                <span
                    class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $ticket->category === 'school' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $ticket->category === 'school' ? 'Paket Kunjungan Sekolah (Min. ' . $ticket->min_participants . ' Peserta)' : 'Tiket Masuk Reguler' }}
                </span>
                <h1 class="text-3xl font-extrabold text-gray-900 mt-3">{{ $ticket->name }}</h1>
                <p class="text-2xl font-bold text-emerald-700 mt-2">Rp {{ number_format($ticket->price, 0, ',', '.') }}
                    <span class="text-sm font-normal text-gray-500">/ orang</span></p>
            </div>

            <div class="border-t pt-4">
                <h2 class="font-bold text-gray-900 mb-2">Deskripsi Fasilitas</h2>
                <p class="text-gray-600 leading-relaxed">{{ $ticket->description }}</p>
            </div>

            @if($ticket->terms)
                <div class="bg-gray-50 border rounded-lg p-4">
                    <h2 class="font-bold text-gray-900 text-sm mb-1">Syarat & Ketentuan Kunjungan</h2>
                    <p class="text-gray-600 text-sm">{{ $ticket->terms }}</p>
                </div>
            @endif

            <div class="border-t pt-6 flex justify-end">
                <a href="{{ route('orders.create', $ticket) }}"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-lg">
                    {{ $ticket->category === 'school' ? 'Ajukan Paket Sekarang' : 'Pesan Tiket Sekarang' }}
                </a>
            </div>
        </div>
    </main>
</body>

</html>