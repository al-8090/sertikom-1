<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Tiket / Paket - Admin</title>
     <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 text-gray-800 py-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-sm">
        <h1 class="text-xl font-bold mb-6">Edit: {{ $ticket->name }}</h1>

        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium">Nama Tiket / Paket</label>
                <input type="text" name="name" value="{{ old('name', $ticket->name) }}" required
                    class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Kategori</label>
                    <select name="category" class="mt-1 w-full border rounded-lg px-3 py-2">
                        <option value="general" {{ $ticket->category === 'general' ? 'selected' : '' }}>Tiket Umum
                            (General)</option>
                        <option value="school" {{ $ticket->category === 'school' ? 'selected' : '' }}>Paket Sekolah
                            (School)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Harga per Orang (Rp)</label>
                    <input type="number" name="price" value="{{ old('price', (int) $ticket->price) }}" min="0" required
                        class="mt-1 w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium">Minimal Peserta</label>
                <input type="number" name="min_participants"
                    value="{{ old('min_participants', $ticket->min_participants) }}" min="1" required
                    class="mt-1 w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Deskripsi Fasilitas</label>
                <textarea name="description" rows="3" required
                    class="mt-1 w-full border rounded-lg px-3 py-2">{{ old('description', $ticket->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium">Ketentuan Kunjungan (Opsional)</label>
                <textarea name="terms" rows="2"
                    class="mt-1 w-full border rounded-lg px-3 py-2">{{ old('terms', $ticket->terms) }}</textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" {{ $ticket->is_active ? 'checked' : '' }}
                    id="is_active">
                <label for="is_active" class="text-sm">Aktifkan produk ini di halaman depan</label>
            </div>
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.tickets.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg text-sm">Batal</a>
                <button type="submit"
                    class="px-5 py-2 bg-emerald-600 text-white font-semibold rounded-lg text-sm">Update</button>
            </div>
        </form>
    </div>
</body>

</html>