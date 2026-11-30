<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Riwayat Pesanan & E-Ticket Saya</h2>
            <a href="{{ route('home') }}"
                class="bg-emerald-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-emerald-700">+ Pesan Tiket
                Baru</a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if($orders->isEmpty())
                    <p class="text-gray-500 text-center py-8">Belum ada riwayat pemesanan. <a href="{{ route('home') }}"
                            class="text-emerald-600 underline">Pesan tiket sekarang</a>.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Kode Order</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tiket / Paket</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Tgl Kunjungan</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Total</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Approval</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Pembayaran</th>
                                    <th class="px-4 py-3 text-right font-semibold text-gray-600">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="px-4 py-3 font-mono font-semibold">{{ $order->order_code }}</td>
                                        <td class="px-4 py-3">{{ $order->ticket->name }} ({{ $order->quantity }}x)</td>
                                        <td class="px-4 py-3">{{ $order->visit_date->format('d M Y') }}</td>
                                        <td class="px-4 py-3 font-semibold">Rp
                                            {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td class="px-4 py-3 uppercase text-xs font-bold">
                                            {{ str_replace('_', ' ', $order->approval_status) }}</td>
                                        <td
                                            class="px-4 py-3 uppercase text-xs font-bold {{ $order->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $order->payment_status }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('orders.show', $order) }}"
                                                class="text-emerald-700 font-semibold hover:underline">
                                                {{ $order->payment_status === 'paid' ? 'Lihat E-Ticket' : 'Detail / Bayar' }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>