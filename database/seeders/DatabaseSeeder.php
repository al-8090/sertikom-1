<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Uji
        User::create([
            'name' => 'Admin Nice Park',
            'email' => 'admin@nicepark.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '081200000001',
        ]);

        // 2. Akun Pelanggan Uji
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'customer@nicepark.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '081200000002',
        ]);

        // 3. Data Awal Tiket Umum & Paket Sekolah
        Ticket::insert([
            [
                'name' => 'Tiket Masuk Reguler (Weekday)',
                'category' => 'general',
                'description' => 'Akses masuk area rekreasi The Nice Park Rumpin, taman satwa mini, dan spot foto utama pada hari Senin - Jumat.',
                'terms' => 'Berlaku untuk 1 kali masuk sesuai tanggal kunjungan yang dipilih. Tiket yang sudah dibeli tidak dapat di-refund.',
                'price' => 30000,
                'min_participants' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tiket Masuk Reguler (Weekend & Libur Nasional)',
                'category' => 'general',
                'description' => 'Akses masuk seluruh area rekreasi The Nice Park Rumpin pada akhir pekan dan hari libur nasional.',
                'terms' => 'Berlaku untuk 1 kali masuk sesuai tanggal kunjungan. Anak usia di atas 2 tahun wajib memiliki tiket.',
                'price' => 40000,
                'min_participants' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paket Edukasi Sekolah (TK / SD)',
                'category' => 'school',
                'description' => 'Paket kunjungan rombongan sekolah meliputi tiket masuk, pemandu edukasi satwa, area berkumpul rombongan, dan 1 paket makan siang siswa.',
                'terms' => 'Minimal pemesanan 30 peserta. Wajib mengajukan jadwal minimal H-3 sebelum kunjungan dan menunggu persetujuan admin.',
                'price' => 65000,
                'min_participants' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paket Outing & Field Trip (SMP / SMA)',
                'category' => 'school',
                'description' => 'Paket wisata edukasi dan outbound ringan untuk rombongan pelajar SMP/SMA beserta fasilitas aula terbuka dan makan siang.',
                'terms' => 'Minimal pemesanan 40 peserta. Pembayaran dilakukan setelah pengajuan jadwal disetujui oleh pihak pengelola.',
                'price' => 75000,
                'min_participants' => 40,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
