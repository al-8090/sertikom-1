<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Nice Park Rumpin - E-Ticketing</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=3">
    <link rel="shortcut icon" type="image/svg+xml" href="/favicon.svg?v=3">

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-50 text-gray-800 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex justify-between items-center">
            <a href="{{ route('home') }}" class="font-bold text-xl text-emerald-700">
                🌿 The Nice Park Rumpin
            </a>
            <div class="flex items-center gap-4">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                            class="text-sm font-semibold text-emerald-700 hover:underline">Dashboard Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Tiket
                            Saya</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-600 hover:text-red-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                        class="text-sm font-medium text-gray-700 hover:text-emerald-700">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="bg-emerald-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-emerald-700">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-emerald-700 text-white py-14">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-3xl sm:text-4xl font-extrabold mb-3">Wisata Edukasi & Rekreasi Keluarga di Rumpin</h1>
            <p class="text-emerald-100 max-w-2xl mx-auto">Pesan tiket masuk reguler secara instan atau ajukan paket
                kunjungan edukasi rombongan sekolah dengan mudah.</p>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-12 space-y-14">
        <!-- Bagian 1: Tiket Masuk Umum -->
        <section>
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">🎟️ Tiket Masuk Umum</h2>
                <p class="text-sm text-gray-600">Pembayaran instan & E-Ticket langsung terbit otomatis.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($generalTickets as $ticket)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-between">
                        <div>
                            <span
                                class="inline-block bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded mb-2">Tiket
                                Reguler</span>
                            <h3 class="text-xl font-bold text-gray-900">{{ $ticket->name }}</h3>
                            <p class="text-gray-600 text-sm mt-2">{{ $ticket->description }}</p>
                            @if($ticket->terms)
                                <p class="text-xs text-gray-500 mt-3 bg-gray-50 p-2.5 rounded border">
                                    <strong>Ketentuan:</strong> {{ $ticket->terms }}
                                </p>
                            @endif
                        </div>
                        <div class="mt-6 pt-4 border-t flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-500 block">Harga per orang</span>
                                <span class="text-2xl font-extrabold text-emerald-700">Rp
                                    {{ number_format($ticket->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('orders.create', $ticket) }}"
                                class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                                Beli Tiket
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada tiket umum yang tersedia.</p>
                @endforelse
            </div>
        </section>

        <!-- Bagian 2: Paket Kunjungan Sekolah -->
        <section>
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900">🏫 Paket Kunjungan Sekolah</h2>
                <p class="text-sm text-gray-600">Khusus rombongan sekolah. Ajukan jadwal kunjungan terlebih dahulu untuk
                    dikonfirmasi Admin sebelum pembayaran.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                @forelse($schoolPackages as $package)
                    <div class="bg-white rounded-xl shadow-sm border border-amber-200 p-6 flex flex-col justify-between">
                        <div>
                            <span
                                class="inline-block bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded mb-2">
                                Min. {{ $package->min_participants }} Peserta
                            </span>
                            <h3 class="text-xl font-bold text-gray-900">{{ $package->name }}</h3>
                            <p class="text-gray-600 text-sm mt-2">{{ $package->description }}</p>
                            @if($package->terms)
                                <p class="text-xs text-gray-500 mt-3 bg-amber-50/50 p-2.5 rounded border border-amber-100">
                                    <strong>Ketentuan:</strong> {{ $package->terms }}
                                </p>
                            @endif
                        </div>
                        <div class="mt-6 pt-4 border-t flex items-center justify-between">
                            <div>
                                <span class="text-xs text-gray-500 block">Harga per siswa</span>
                                <span class="text-2xl font-extrabold text-amber-700">Rp
                                    {{ number_format($package->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('orders.create', $package) }}"
                                class="bg-amber-600 hover:bg-amber-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                                Ajukan Paket
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Belum ada paket sekolah yang tersedia.</p>
                @endforelse
            </div>
        </section>
    </main>

</body>

</html>