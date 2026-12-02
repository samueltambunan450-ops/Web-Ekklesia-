<?php

namespace Database\Seeders;

use App\Models\BoardMember;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BoardMemberCompleteSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing data
        BoardMember::truncate();

        $members = [
            // Inti Kepengurusan
            [
                'name' => 'Jodi Simanjuntak',
                'slug' => 'jodi-simanjuntak',
                'position' => 'Ketua',
                'photo_path' => null,
                'sort_order' => 1,
                'period' => '2026-2028',
                'vision' => 'Menjadikan Naposo Ekklesia sebagai wadah pembinaan anak muda yang solid, inovatif, dan berdampak positif bagi gereja dan masyarakat.',
                'mission' => "1. Meningkatkan kualitas spiritual anggota melalui ibadah dan pembinaan rutin\n2. Mengembangkan kreativitas dan talenta anak muda dalam pelayanan\n3. Membangun persekutuan yang erat dan kekeluargaan yang hangat\n4. Melaksanakan program-program yang relevan dengan kebutuhan anak muda masa kini\n5. Menjalin kerjasama dengan unit Naposo lain untuk saling memperkuat",
                'programs' => "1. Ibadah Minggu rutin dengan tema aktual\n2. Retreat dan Camp Rohani tahunan\n3. Bakti Sosial ke masyarakat\n4. Workshop pengembangan talenta\n5. Kegiatan olahraga dan seni"
            ],
            [
                'name' => 'Sandro Siregar',
                'slug' => 'sandro-siregar',
                'position' => 'Wakil Ketua',
                'photo_path' => null,
                'sort_order' => 2,
                'period' => '2026-2028',
                'vision' => 'Mendukung Ketua dalam mewujudkan Naposo Ekklesia yang solid dan berdampak.',
                'mission' => "1. Membantu koordinasi seluruh seksi-seksi\n2. Mengawasi jalannya program kerja\n3. Menjadi penghubung antara pengurus dan anggota\n4. Menggantikan Ketua saat berhalangan",
                'programs' => "1. Koordinasi rutin dengan seksi-seksi\n2. Evaluasi program bulanan\n3. Pengembangan sistem komunikasi internal"
            ],
            [
                'name' => 'Devi P Sari Siallagan',
                'slug' => 'devi-p-sari-siallagan',
                'position' => 'Sekretaris',
                'photo_path' => null,
                'sort_order' => 3,
                'period' => '2026-2028',
                'vision' => 'Mengelola administrasi kepengurusan dengan rapi, tertib, dan transparan.',
                'mission' => "1. Mengelola surat menyurat dan dokumentasi\n2. Membuat notulen rapat pengurus\n3. Menyimpan arsip kegiatan\n4. Membuat laporan pertanggungjawaban",
                'programs' => "1. Digitalisasi arsip dan dokumentasi\n2. Sistem pelaporan online\n3. Database anggota terstruktur"
            ],
            [
                'name' => 'Loliana Tobing',
                'slug' => 'loliana-tobing',
                'position' => 'Bendahara',
                'photo_path' => null,
                'sort_order' => 4,
                'period' => '2026-2028',
                'vision' => 'Mengelola keuangan dengan transparan, akuntabel, dan bertanggung jawab.',
                'mission' => "1. Mengelola kas dan keuangan organisasi\n2. Membuat laporan keuangan berkala\n3. Mengajukan proposal dana untuk kegiatan\n4. Melakukan pembukuan yang rapi",
                'programs' => "1. Sistem pembukuan digital\n2. Laporan keuangan bulanan\n3. Transparansi keuangan kepada anggota"
            ],
            
            // Seksi Kerohanian
            [
                'name' => 'Gita Simanjuntak',
                'slug' => 'gita-simanjuntak',
                'position' => 'Koordinator Sie Kerohanian',
                'photo_path' => null,
                'sort_order' => 5,
                'period' => '2026-2028',
                'vision' => 'Meningkatkan kualitas spiritual anggota melalui berbagai program pembinaan.',
                'mission' => "1. Mengkoordinir ibadah minggu\n2. Mengadakan PA dan diskusi rohani\n3. Mengatur pembicara dan liturgi\n4. Membina kehidupan doa anggota",
                'programs' => "1. Ibadah Minggu dengan tema aktual\n2. PA (Pendalaman Alkitab) mingguan\n3. Doa pagi online\n4. Retreat rohani"
            ],
            [
                'name' => 'Pandu Sigalingging',
                'slug' => 'pandu-sigalingging',
                'position' => 'Anggota Sie Kerohanian',
                'photo_path' => null,
                'sort_order' => 6,
                'period' => '2026-2028',
                'vision' => 'Mendukung program kerohanian untuk pertumbuhan iman anggota.',
                'mission' => "1. Membantu koordinator dalam pelaksanaan program\n2. Menjadi pemimpin PA\n3. Mengatur jadwal pelayanan\n4. Dokumentasi kegiatan rohani",
                'programs' => "Program sesuai arahan koordinator"
            ],
            
            // Seksi Media Kreatif
            [
                'name' => 'Fhrada Tambunan',
                'slug' => 'fhrada-tambunan',
                'position' => 'Koordinator Sie Media Kreatif',
                'photo_path' => null,
                'sort_order' => 7,
                'period' => '2026-2028',
                'vision' => 'Memaksimalkan media sosial dan konten kreatif untuk menyebarkan informasi dan inspirasi.',
                'mission' => "1. Mengelola media sosial Naposo\n2. Membuat konten kreatif dan menarik\n3. Dokumentasi kegiatan\n4. Desain publikasi",
                'programs' => "1. Update Instagram dan Facebook rutin\n2. Video dokumentasi kegiatan\n3. Desain poster dan publikasi\n4. Website management"
            ],
            [
                'name' => 'Kencana Hutabarat',
                'slug' => 'kencana-hutabarat',
                'position' => 'Anggota Sie Media Kreatif',
                'photo_path' => null,
                'sort_order' => 8,
                'period' => '2026-2028',
                'vision' => 'Mendukung publikasi dan dokumentasi kegiatan Naposo.',
                'mission' => "1. Fotografi dan videografi\n2. Editing konten\n3. Membantu desain publikasi\n4. Mengelola arsip digital",
                'programs' => "Program sesuai arahan koordinator"
            ],
            
            // Seksi Olahraga
            [
                'name' => 'Ellen Sihombing',
                'slug' => 'ellen-sihombing',
                'position' => 'Koordinator Sie Olahraga',
                'photo_path' => null,
                'sort_order' => 9,
                'period' => '2026-2028',
                'vision' => 'Mengembangkan kebugaran dan sportivitas anggota melalui kegiatan olahraga.',
                'mission' => "1. Mengadakan kegiatan olahraga rutin\n2. Mengikuti turnamen antar Naposo\n3. Membina tim olahraga\n4. Promosi hidup sehat",
                'programs' => "1. Futsal rutin bulanan\n2. Volley bersama\n3. Badminton tournament\n4. Senam pagi"
            ],
            
            // Seksi Humas
            [
                'name' => 'Songgop Silitonga',
                'slug' => 'songgop-silitonga',
                'position' => 'Koordinator Sie Humas',
                'photo_path' => null,
                'sort_order' => 10,
                'period' => '2026-2028',
                'vision' => 'Membangun hubungan baik dengan internal dan eksternal organisasi.',
                'mission' => "1. Menjalin kerjasama dengan unit lain\n2. Mengurus perizinan kegiatan\n3. Mengelola hubungan dengan gereja\n4. Publikasi eksternal",
                'programs' => "1. Kerjasama dengan Naposo lain\n2. Event bersama gereja\n3. Networking dengan organisasi pemuda"
            ],
            
            // Seksi Koor
            [
                'name' => 'Romaito Sitanggang',
                'slug' => 'romaito-sitanggang',
                'position' => 'Koordinator Sie Koor',
                'photo_path' => null,
                'sort_order' => 11,
                'period' => '2026-2028',
                'vision' => 'Mengembangkan talenta musik dan vokal untuk memuliakan Tuhan.',
                'mission' => "1. Melatih paduan suara Naposo\n2. Mengatur jadwal latihan\n3. Mempersiapkan penampilan\n4. Mengembangkan repertoar lagu",
                'programs' => "1. Latihan rutin mingguan\n2. Penampilan di ibadah\n3. Konser tahunan\n4. Rekaman lagu rohani"
            ],
            [
                'name' => 'Yudha Pasaribu',
                'slug' => 'yudha-pasaribu',
                'position' => 'Anggota Sie Koor',
                'photo_path' => null,
                'sort_order' => 12,
                'period' => '2026-2028',
                'vision' => 'Mendukung pengembangan musik rohani di Naposo.',
                'mission' => "1. Membantu koordinator dalam latihan\n2. Menjadi anggota aktif koor\n3. Mengatur sound system\n4. Dokumentasi penampilan",
                'programs' => "Program sesuai arahan koordinator"
            ],
        ];

        foreach ($members as $member) {
            BoardMember::create($member);
        }
    }
}
