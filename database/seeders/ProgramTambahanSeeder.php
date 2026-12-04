<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramTambahanSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Beasiswa Perlengkapan Sekolah Anak Kurang Mampu',
                'category' => 'Pendidikan',
                'description' => 'Pengadaan tas, seragam, sepatu, dan alat tulis untuk siswa SD dan SMP dari keluarga prasejahtera di Kecamatan Bengkalis.',
                'target_amount' => 15000000,
                'status' => 'berjalan',
            ],
            [
                'title' => 'Bantuan Buku & Pojok Baca Pemuda Desa',
                'category' => 'Pendidikan',
                'description' => 'Pengadaan buku bacaan, rak buku, dan fasilitas belajar gratis untuk taman baca masyarakat binaan Karang Taruna.',
                'target_amount' => 12000000,
                'status' => 'berjalan',
            ],
            [
                'title' => 'Santunan Lansia & Warga Duafa',
                'category' => 'Sosial',
                'description' => 'Penyaluran paket sembako, kebutuhan harian, dan bantuan biaya hidup bagi lansia sebatang kara serta keluarga prasejahtera.',
                'target_amount' => 20000000,
                'status' => 'berjalan',
            ],
            [
                'title' => 'Dukungan Kesehatan & Kursi Roda Warga',
                'category' => 'Sosial',
                'description' => 'Pengadaan alat bantu jalan, kursi roda, dan bantuan biaya pengobatan bagi warga kurang mampu yang membutuhkan.',
                'target_amount' => 18000000,
                'status' => 'berjalan',
            ],
            [
                'title' => 'Bantuan Darurat Korban Angin Puting Beliung',
                'category' => 'Bencana',
                'description' => 'Bantuan perbaikan atap rumah, terpal, selimut, dan logistik darurat bagi warga terdampak angin kencang di pesisir Bengkalis.',
                'target_amount' => 25000000,
                'status' => 'berjalan',
            ],
            [
                'title' => 'Logistik & Air Bersih Wilayah Terdampak Bencana',
                'category' => 'Bencana',
                'description' => 'Penyediaan masker, air bersih, makanan siap saji, dan perlengkapan siaga bencana untuk posko dan relawan lapangan.',
                'target_amount' => 20000000,
                'status' => 'berjalan',
            ],
        ];

        foreach ($programs as $item) {
            Program::firstOrCreate(
                ['title' => $item['title']],
                $item
            );
        }
    }
}
