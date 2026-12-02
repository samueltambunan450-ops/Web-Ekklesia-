<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan data lama
        Activity::truncate();

        $activities = [
            [
                'title' => 'Latihan Musik & Song Leader',
                'date' => '2026-11-02',
                'time' => '18:30 WIB',
                'category' => 'latihan',
                'color' => '#10B981',
                'location' => 'Ruang Konsistori HKBP Mahanaim',
                'description' => 'Latihan rutin pemusik dan pemandu lagu untuk persiapan ibadah pemuda dan kebaktian minggu.',
                'is_featured' => true,
            ],
            [
                'title' => 'Ibadah Pemuda Naposo Ekklesia',
                'date' => '2026-11-07',
                'time' => '19:00 WIB',
                'category' => 'ibadah',
                'color' => '#1E6BFF',
                'location' => 'Gedung Gereja HKBP Mahanaim',
                'description' => 'Ibadah rutin persekutuan anak muda HKBP Mahanaim bertumbuh dalam iman dan kasih persaudaraan.',
                'is_featured' => true,
            ],
            [
                'title' => 'Latihan Vokal & Choir Naposo',
                'date' => '2026-11-09',
                'time' => '19:00 WIB',
                'category' => 'latihan',
                'color' => '#10B981',
                'location' => 'Gedung Serbaguna HKBP',
                'description' => 'Latihan olah vokal, pembagian suara, dan persiapan penampilan koor pemuda.',
                'is_featured' => false,
            ],
            [
                'title' => 'Fellowship & Games Rohani',
                'date' => '2026-11-14',
                'time' => '16:30 WIB',
                'category' => 'fellowship',
                'color' => '#F59E0B',
                'location' => 'Taman & Aula HKBP Mahanaim',
                'description' => 'Persekutuan santai, ice breaking, sharing firman Tuhan, dan games kebersamaan antar sektor.',
                'is_featured' => true,
            ],
            [
                'title' => 'Pelayanan Kasih & Diakonia',
                'date' => '2026-11-21',
                'time' => '09:00 WIB',
                'category' => 'pelayanan',
                'color' => '#8B5CF6',
                'location' => 'Panti Asuhan Kasih Batam',
                'description' => 'Aksi bakti sosial, ibadah bersama anak panti asuhan, dan penyerahan bingkisan kasih.',
                'is_featured' => true,
            ],
            [
                'title' => 'Rapat Pleno Pengurus Naposo',
                'date' => '2026-11-28',
                'time' => '19:30 WIB',
                'category' => 'rapat',
                'color' => '#EC4899',
                'location' => 'Ruang Rapat Pemuda',
                'description' => 'Evaluasi program kerja bulan November dan koordinasi persiapan panitia Natal Naposo 2026.',
                'is_featured' => false,
            ],
            [
                'title' => 'Latihan Paduan Suara Akbar Natal',
                'date' => '2026-12-02',
                'time' => '19:00 WIB',
                'category' => 'latihan',
                'color' => '#10B981',
                'location' => 'Gedung Gereja HKBP Mahanaim',
                'description' => 'Latihan gabungan paduan suara Naposo Ekklesia untuk malam perayaan Natal.',
                'is_featured' => true,
            ],
            [
                'title' => 'Ibadah Masa Adven & Doa Malam',
                'date' => '2026-12-07',
                'time' => '19:00 WIB',
                'category' => 'ibadah',
                'color' => '#1E6BFF',
                'location' => 'Gedung Gereja HKBP Mahanaim',
                'description' => 'Ibadah menyambut masa Adven dan doa bersama seluruh pemuda Naposo Ekklesia.',
                'is_featured' => true,
            ],
            [
                'title' => 'Perayaan Natal Naposo Ekklesia 2026',
                'date' => '2026-12-19',
                'time' => '18:00 WIB',
                'category' => 'khusus',
                'color' => '#3CC8FF',
                'location' => 'Gedung Utama HKBP Mahanaim',
                'description' => 'Perayaan dan Ibadah Natal Akbar Pemuda Naposo Ekklesia HKBP Mahanaim Batam.',
                'is_featured' => true,
            ],
        ];

        foreach ($activities as $activity) {
            Activity::create($activity);
        }
    }
}
