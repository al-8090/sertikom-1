<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Pesanan #{{ $order->order_code }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-sm">
                    {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">{{ session('error') }}
                </div>
            @endif

            <!-- Kartu E-Ticket jika sudah Lunas -->
            @if($order->payment_status === 'paid' && $order->eTicket)
                <div class="bg-emerald-700 text-white rounded-xl p-6 shadow-md border-2 border-dashed border-emerald-300">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs uppercase tracking-wider bg-emerald-900 px-2.5 py-1 rounded">E-Ticket
                                Resmi</span>
                            <h3 class="text-2xl font-extrabold mt-2">The Nice Park Rumpin</h3>
                            <p class="text-emerald-100 text-sm">{{ $order->ticket->name }} ({{ $order->quantity }} Orang)
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-xs text-emerald-200 block">Tanggal Kunjungan</span>
                            <span class="font-bold">{{ $order->visit_date->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div
                        class="mt-6 pt-4 border-t border-emerald-500 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div>
                            <span class="text-xs text-emerald-200 block">Kode Tiket (Tunjukkan di Pintu Masuk):</span>
                            <span
                                class="text-2xl font-mono font-bold tracking-widest">{{ $order->eTicket->ticket_code }}</span>
                        </div>
                        <span
                            class="px-3 py-1 rounded-full text-xs font-bold {{ $order->eTicket->is_used ? 'bg-red-500 text-white' : 'bg-white text-emerald-800' }}">
                            {{ $order->eTicket->is_used ? 'SUDAH DIGUNAKAN' : 'AKTIF / SIAP DIPAKAI' }}
                        </span>
                    </div>
                </div>
            @endif

            <!-- Rincian Pesanan -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500 text-sm">Status Persetujuan</span>
                    <span class="font-semibold text-sm uppercase">
                        @if($order->approval_status === 'pending_approval')
                            <span class="text-amber-600">Menunggu Konfirmasi Admin</span>
                        @elseif($order->approval_status === 'approved')
                            <span class="text-emerald-600">Disetujui</span>
                        @else
                            <span class="text-red-600">Ditolak ({{ $order->rejection_reason }})</span>
                        @endif
                    </span>
                </div>

                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500 text-sm">Status Pembayaran</span>
                    <span
                        class="font-bold text-sm uppercase {{ $order->payment_status === 'paid' ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $order->payment_status }}
                    </span>
                </div>

                <div class="grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-gray-500 block">Paket / Tiket</span>
                        <span class="font-semibold">{{ $order->ticket->name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Tanggal Kunjungan</span>
                        <span class="font-semibold">{{ $order->visit_date->format('d F Y') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Jumlah Peserta</span>
                        <span class="font-semibold">{{ $order->quantity }} orang</span>
                    </div>
                    <div>
                        <span class="text-gray-500 block">Total Tagihan</span>
                        <span class="font-bold text-lg text-emerald-700">Rp
                            {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    @if($order->school_name)
                        <div class="sm:col-span-2 bg-gray-50 p-3 rounded border">
                            <span class="text-gray-500 text-xs block">Info Sekolah</span>
                            <p class="font-semibold">{{ $order->school_name }} — PIC: {{ $order->pic_name }}
                                ({{ $order->pic_phone }})</p>
                        </div>
                    @endif
                </div>

                <!-- Tombol Bayar Midtrans (Muncul hanya jika Approved & Unpaid) -->
                @if($order->approval_status === 'approved' && $order->payment_status !== 'paid')
                    <div class="pt-4 border-t flex justify-end">
                        <button id="pay-button"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3 rounded-lg shadow">
                            💳 Bayar Sekarang via Midtrans
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Script Midtrans Snap Sandbox -->
    @if($order->approval_status === 'approved' && $order->payment_status !== 'paid')
        <script src="https://midtrans.com" data-client-key="{{ config('midtrans.client_key') }}"></script>
        <script>
            document.getElementById('pay-button').addEventListener('click', async function () {
                const btn = this;
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                try {
                    const response = await fetch("{{ route('orders.pay', $order) }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await response.json();

                    if (data.snap_token) {
                        window.snap.pay(data.snap_token, {
                            onSuccess: function () { window.location.reload(); },
                            onPending: function () { window.location.reload(); },
                            onError: function () { alert('Pembayaran gagal, silakan coba lagi.'); btn.disabled = false; btn.textContent = '💳 Bayar Sekarang via Midtrans'; },
                            onClose: function () { btn.disabled = false; btn.textContent = '💳 Bayar Sekarang via Midtrans'; }
                        });
                    }
                } catch (e) {
                    alert('Terjadi kesalahan koneksi ke payment gateway.');
                    btn.disabled = false;
                    btn.textContent = '💳 Bayar Sekarang via Midtrans';
                }
            });
        </script>
    @endif
</x-app-layout>