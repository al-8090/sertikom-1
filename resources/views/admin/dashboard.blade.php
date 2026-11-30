<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - The Nice Park Rumpin</title>
     <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 text-gray-800">
    <nav class="bg-emerald-800 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('admin.dashboard') }}" class="font-bold text-lg">Admin Nice Park</a>
                <a href="{{ route('admin.tickets.index') }}" class="text-sm hover:underline">Kelola Tiket</a>
                <a href="{{ route('admin.orders.index') }}" class="text-sm hover:underline">Pesanan & Approval</a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="text-sm bg-emerald-900 px-3 py-1.5 rounded hover:bg-red-600">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8 space-y-8">
        @if(session('success'))
            <div class="p-4 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-lg text-sm font-medium">
                {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="p-4 bg-red-100 border border-red-300 text-red-800 rounded-lg text-sm font-medium">
                {{ session('error') }}</div>
        @endif

        <!-- Ringkasan Statistik -->
        <div class="grid sm:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <span class="text-xs text-gray-500">Total Produk Tiket</span>
                <p class="text-2xl font-bold mt-1">{{ $stats['total_tickets'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-amber-500">
                <span class="text-xs text-gray-500">Menunggu Approval Sekolah</span>
                <p class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['pending_approvals'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <span class="text-xs text-gray-500">Pesanan Lunas</span>
                <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $stats['paid_orders'] }}</p>
            </div>
            <div class="bg-white p-5 rounded-xl shadow-sm">
                <span class="text-xs text-gray-500">Total Pendapatan</span>
                <p class="text-2xl font-bold text-emerald-700 mt-1">Rp
                    {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Form Validasi E-Ticket Pintu Masuk -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h2 class="font-bold text-lg mb-3">🔍 Validasi Kode E-Ticket Pengunjung</h2>
            <form method="POST" action="{{ route('admin.etickets.verify') }}" class="flex gap-3 max-w-lg">
                @csrf
                <input type="text" name="ticket_code" placeholder="Masukkan kode (Contoh: ETIX-XXXXXXXXXX)" required
                    class="flex-1 rounded-lg border-gray-300 border px-3 py-2 text-sm uppercase">
                <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2 rounded-lg text-sm">
                    Cek & Gunakan
                </button>
            </form>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-lg">Pesanan Terbaru</h2>
                <a href="{{ route('admin.orders.index') }}"
                    class="text-sm text-emerald-700 font-semibold hover:underline">Lihat Semua →</a>
            </div>
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left">Kode</th>
                        <th class="px-4 py-2 text-left">Pemesan</th>
                        <th class="px-4 py-2 text-left">Paket</th>
                        <th class="px-4 py-2 text-left">Total</th>
                        <th class="px-4 py-2 text-left">Approval</th>
                        <th class="px-4 py-2 text-left">Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($recentOrders as $order)
                        <tr>
                            <td class="px-4 py-2 font-mono">{{ $order->order_code }}</td>
                            <td class="px-4 py-2">{{ $order->user->name }}</td>
                            <td class="px-4 py-2">{{ $order->ticket->name }} ({{ $order->quantity }}x)</td>
                            <td class="px-4 py-2">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 uppercase text-xs font-bold">{{ $order->approval_status }}</td>
                            <td class="px-4 py-2 uppercase text-xs font-bold">{{ $order->payment_status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</body>

</html>