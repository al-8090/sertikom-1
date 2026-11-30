<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tiket & Paket - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-emerald-800 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">Admin Nice Park</a>
                <a href="{{ route('admin.tickets.index') }}" class="text-sm underline font-semibold">Kelola Tiket</a>
                <a href="{{ route('admin.orders.index') }}" class="text-sm hover:underline">Pesanan & Approval</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="text-sm bg-emerald-900 px-3 py-1.5 rounded hover:bg-red-600">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-bold">Daftar Tiket Umum & Paket Sekolah</h1>

                <div class="flex items-center gap-3">
                    <!-- Tombol Back ke Dashboard Admin -->
                    <a href="{{ route('admin.dashboard') }}"
                        class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-lg text-sm transition">
                        &larr; Kembali
                    </a>

                    <!-- Tombol Tambah Tiket -->
                    <a href="{{ route('admin.tickets.create') }}"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                        + Tambah Tiket / Paket
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left">Nama Produk</th>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-left">Harga</th>
                            <th class="px-4 py-3 text-left">Min. Peserta</th>
                            <th class="px-4 py-3 text-left">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse($tickets as $ticket)
                            <tr>
                                <td class="px-4 py-3 font-semibold">{{ $ticket->name }}</td>
                                <td class="px-4 py-3 uppercase text-xs font-bold">
                                    <span
                                        class="px-2 py-0.5 rounded {{ $ticket->category === 'school' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $ticket->category }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">Rp {{ number_format($ticket->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $ticket->min_participants }} org</td>
                                <td
                                    class="px-4 py-3 text-xs font-bold {{ $ticket->is_active ? 'text-emerald-600' : 'text-red-500' }}">
                                    {{ $ticket->is_active ? 'AKTIF' : 'NONAKTIF' }}
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <a href="{{ route('admin.tickets.edit', $ticket) }}"
                                        class="text-blue-600 hover:underline font-medium">Edit</a>
                                    <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}"
                                        class="inline" onsubmit="return confirm('Hapus tiket ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-red-600 hover:underline font-medium">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada produk tiket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>

</html>