<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $ticket->category === 'school' ? 'Form Pengajuan Paket Sekolah' : 'Form Pemesanan Tiket' }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="border-b pb-4 mb-6">
                    <h3 class="text-lg font-bold text-gray-900">{{ $ticket->name }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ $ticket->description }}</p>
                    <p class="text-emerald-700 font-bold mt-2">
                        Harga: Rp {{ number_format($ticket->price, 0, ',', '.') }} / orang
                        @if($ticket->category === 'school')
                            <span class="text-xs text-amber-700 font-normal">(Minimal {{ $ticket->min_participants }}
                                peserta)</span>
                        @endif
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('orders.store', $ticket) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tanggal Kunjungan</label>
                        <input type="date" name="visit_date" min="{{ date('Y-m-d') }}" value="{{ old('visit_date') }}"
                            required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">
                            {{ $ticket->category === 'school' ? 'Jumlah Peserta (Siswa & Pendamping)' : 'Jumlah Tiket' }}
                        </label>
                        <input type="number" id="quantity" name="quantity" min="{{ $ticket->min_participants }}"
                            value="{{ old('quantity', $ticket->min_participants) }}" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    @if($ticket->category === 'school')
                        <div class="pt-4 border-t space-y-4">
                            <h4 class="font-semibold text-gray-800">Data Rombongan Sekolah</h4>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama Sekolah / Instansi</label>
                                <input type="text" name="school_name" value="{{ old('school_name') }}" required
                                    placeholder="Contoh: SDN Rumpin 01"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div class="grid sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nama Penanggung Jawab
                                        (PIC)</label>
                                    <input type="text" name="pic_name" value="{{ old('pic_name', auth()->user()->name) }}"
                                        required
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp PIC</label>
                                    <input type="text" name="pic_phone"
                                        value="{{ old('pic_phone', auth()->user()->phone) }}" required
                                        placeholder="0812xxxxxxxx"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>
                            </div>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Catatan Tambahan (Opsional)</label>
                        <textarea name="notes" rows="2"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('notes') }}</textarea>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg border flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-600">Estimasi Total Bayar:</span>
                        <span id="total-preview" class="text-xl font-bold text-emerald-700">
                            Rp {{ number_format($ticket->price * $ticket->min_participants, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-end gap-3 pt-4">
                        <a href="{{ route('home') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm">Batal</a>
                        <button type="submit"
                            class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold rounded-md text-sm">
                            {{ $ticket->category === 'school' ? 'Kirim Pengajuan' : 'Lanjut ke Pembayaran' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const price = {{ (int) $ticket->price }};
        const qtyInput = document.getElementById('quantity');
        const preview = document.getElementById('total-preview');
        qtyInput.addEventListener('input', () => {
            const qty = Math.max(0, parseInt(qtyInput.value) || 0);
            preview.textContent = 'Rp ' + (qty * price).toLocaleString('id-ID');
        });
    </script>
</x-app-layout>