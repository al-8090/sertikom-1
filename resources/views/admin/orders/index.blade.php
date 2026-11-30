<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pemesanan - The Nice Park Rumpin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-emerald-800 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">Admin Nice Park</a>
                <a href="{{ route('admin.tickets.index') }}" class="text-sm hover:underline">Kelola Tiket</a>
                <a href="{{ route('admin.orders.index') }}" class="text-sm underline font-semibold">Pesanan & Approval</a>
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

        <div class="bg-white p-6 rounded-xl shadow-sm overflow-x-auto">
            <!-- Header Judul + Tombol Back ke Dashboard -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-xl font-bold">Daftar Semua Pemesanan & Pengajuan Sekolah</h1>
                <a href="{{ route('admin.dashboard') }}"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-4 py-2 rounded-lg text-sm transition">
                    &larr; Kembali ke Dashboard
                </a>
            </div>

            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Order</th>
                        <th class="px-4 py-3 text-left">Pelanggan / Sekolah</th>
                        <th class="px-4 py-3 text-left">Paket & Tgl</th>
                        <th class="px-4 py-3 text-left">Total</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Aksi Approval</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-mono font-bold">{{ $order->order_code }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold">{{ $order->user->name }}</div>
                                @if($order->school_name)
                                    <div class="text-xs text-amber-700 font-medium">🏫 {{ $order->school_name }} (PIC:
                                        {{ $order->pic_name }} - {{ $order->pic_phone }})</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div>{{ $order->ticket->name }} ({{ $order->quantity }} org)</div>
                                <div class="text-xs text-gray-500">Kunjungan: {{ $order->visit_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-4 py-3 font-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="font-bold uppercase block">{{ str_replace('_', ' ', $order->approval_status) }}</span>
                                <span class="text-gray-500 uppercase">Bayar: {{ $order->payment_status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2">
                                @if($order->approval_status === 'pending_approval')
                                    <form method="POST" action="{{ route('admin.orders.approve', $order) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                            class="bg-emerald-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-emerald-700">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="rejection_reason"
                                            value="Kuota rombongan pada tanggal tersebut penuh.">
                                        <button type="submit"
                                            class="bg-red-600 text-white px-3 py-1 rounded text-xs font-semibold hover:bg-red-700">Reject</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-400">Belum ada data pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>
