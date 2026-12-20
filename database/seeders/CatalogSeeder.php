<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Item;
use App\Models\ItemImage;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin.sipad@mail.ugm.ac.id'],
            [
                'name' => 'Admin Katalog SIPAD',
                'nip' => '199001012015011001',
                'password' => 'password123',
                'user_role' => UserRole::Admin,
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $categoriesData = [
            ['name' => 'Web App', 'description' => 'Aplikasi web interaktif berbasis Laravel, React, atau Vue untuk mitra kampus dan industri.'],
            ['name' => 'Mobile App', 'description' => 'Aplikasi mobile Android/iOS lintas platform dengan integrasi REST API.'],
            ['name' => 'IoT & Smart Campus', 'description' => 'Sistem pemantauan sensor, otomasi ruangan, dan dashboard telemetry kampus.'],
            ['name' => 'AI & Data Analytics', 'description' => 'Visualisasi data, prediksi operasional, dan analitik keputusan berbasis web.'],
            ['name' => 'Sistem Informasi', 'description' => 'Digitalisasi alur layanan administrasi, inventaris, dan UMKM.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }

        $tagNames = [
            'Laravel',
            'Tailwind CSS',
            'React',
            'Vue.js',
            'Flutter',
            'MySQL',
            'IoT',
            'GEMASTIK',
        ];

        $tags = [];
        foreach ($tagNames as $tagName) {
            $tags[$tagName] = Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
        }

        $itemsData = [
            ['title' => 'Portal Reservasi Ruang Lab TRPL', 'category' => 'Sistem Informasi', 'partner' => 'TRPL SV UGM', 'team' => 'Tim Alpha', 'tags' => ['Laravel', 'Tailwind CSS', 'MySQL']],
            ['title' => 'Katalog Digital UMKM Kopi Merapi', 'category' => 'Web App', 'partner' => 'UMKM Kopi Merapi', 'team' => 'Tim BaristaDev', 'tags' => ['Laravel', 'Tailwind CSS']],
            ['title' => 'Tracker Inventaris Kopi & Biji Roastery', 'category' => 'Sistem Informasi', 'partner' => 'Kopi Nusantara Jogja', 'team' => 'Tim Roastery', 'tags' => ['Laravel', 'Vue.js', 'MySQL']],
            ['title' => 'Smart Campus Energy Monitor', 'category' => 'IoT & Smart Campus', 'partner' => 'DTEDI SV UGM', 'team' => 'Tim Voltase', 'tags' => ['IoT', 'React', 'MySQL']],
            ['title' => 'Aplikasi Presensi Praktikum QR Mobile', 'category' => 'Mobile App', 'partner' => 'Lab Software TRPL', 'team' => 'Tim Hadirku', 'tags' => ['Flutter', 'Laravel']],
            ['title' => 'Dashboard Monitoring Antrean Kopi Kantin', 'category' => 'Web App', 'partner' => 'Koperasi SV UGM', 'team' => 'Tim KantinFast', 'tags' => ['Laravel', 'Tailwind CSS', 'React']],
            ['title' => 'Prediksi Kunjungan Wisata Sleman', 'category' => 'AI & Data Analytics', 'partner' => 'Dinas Pariwisata Sleman', 'team' => 'Tim DataSight', 'tags' => ['React', 'MySQL']],
            ['title' => 'Sistem Penjadwalan Bimbingan Skripsi', 'category' => 'Sistem Informasi', 'partner' => 'Prodi TRPL UGM', 'team' => 'Tim BimbingIn', 'tags' => ['Laravel', 'Tailwind CSS']],
            ['title' => 'Sensor Kualitas Udara Gedung Herman Yohanes', 'category' => 'IoT & Smart Campus', 'partner' => 'Sekolah Vokasi UGM', 'team' => 'Tim AeroSense', 'tags' => ['IoT', 'Tailwind CSS', 'Laravel']],
            ['title' => 'Aplikasi Pelaporan Kerusakan Fasilitas', 'category' => 'Mobile App', 'partner' => 'Unit Sarpras SV UGM', 'team' => 'Tim LaporCepat', 'tags' => ['Flutter', 'MySQL']],
            ['title' => 'Marketplace Produk Daur Ulang Kampus', 'category' => 'Web App', 'partner' => 'Komunitas Hijau UGM', 'team' => 'Tim EcoLoop', 'tags' => ['Laravel', 'Vue.js', 'Tailwind CSS']],
            ['title' => 'Analitik Kinerja Tim Proyek PAD', 'category' => 'AI & Data Analytics', 'partner' => 'TRPL SV UGM', 'team' => 'Tim InsightPAD', 'tags' => ['Laravel', 'React', 'MySQL']],
            ['title' => 'Aplikasi Kasir Warung Kopi Student Corner', 'category' => 'Mobile App', 'partner' => 'Kopi Student Corner', 'team' => 'Tim KopiPOS', 'tags' => ['Flutter', 'Laravel', 'MySQL']],
            ['title' => 'Sistem Arsip Dokumen Akreditasi Prodi', 'category' => 'Sistem Informasi', 'partner' => 'BPMF SV UGM', 'team' => 'Tim ArsipDigital', 'tags' => ['Laravel', 'MySQL']],
            ['title' => 'Smart Parking Area Gedung TILC', 'category' => 'IoT & Smart Campus', 'partner' => 'TILC SV UGM', 'team' => 'Tim ParkirPintar', 'tags' => ['IoT', 'Vue.js', 'GEMASTIK']],
            ['title' => 'Platform Mentoring Lomba GEMASTIK', 'category' => 'Web App', 'partner' => 'GEMASTIK XIX', 'team' => 'Tim JuaraKode', 'tags' => ['Laravel', 'Tailwind CSS', 'GEMASTIK']],
            ['title' => 'Dashboard Stok Bahan Baku Kopi Artisan', 'category' => 'Sistem Informasi', 'partner' => 'Roastery Kaliurang', 'team' => 'Tim BeanTrack', 'tags' => ['Laravel', 'Tailwind CSS', 'MySQL']],
            ['title' => 'Deteksi Dini Plagiarisme Laporan Praktikum', 'category' => 'AI & Data Analytics', 'partner' => 'Lab RPL UGM', 'team' => 'Tim OriCheck', 'tags' => ['React', 'Laravel']],
            ['title' => 'Aplikasi Panduan Event Kampus Terpadu', 'category' => 'Mobile App', 'partner' => 'BEM SV UGM', 'team' => 'Tim EventKU', 'tags' => ['Flutter', 'Tailwind CSS']],
            ['title' => 'Sistem Peminjaman Alat Kamera & Studio', 'category' => 'Sistem Informasi', 'partner' => 'Studio Multimedia SV', 'team' => 'Tim LensFlow', 'tags' => ['Laravel', 'MySQL']],
            ['title' => 'Pemantau Kelembapan Hidroponik Greenhouse', 'category' => 'IoT & Smart Campus', 'partner' => 'Agrotech Jogja', 'team' => 'Tim HidroNet', 'tags' => ['IoT', 'Laravel', 'GEMASTIK']],
            ['title' => 'Portal Kolaborasi Magang MBKM Industri', 'category' => 'Web App', 'partner' => 'PT. Digital Solusindo', 'team' => 'Tim CareerBridge', 'tags' => ['Laravel', 'Vue.js', 'Tailwind CSS']],
            ['title' => 'Rekomendasi Menu Sehat Kantin Mahasiswa', 'category' => 'AI & Data Analytics', 'partner' => 'Health Promoting Campus', 'team' => 'Tim NutriCampus', 'tags' => ['React', 'Tailwind CSS']],
            ['title' => 'Sistem Tiket Helpdesk IT Sekolah Vokasi', 'category' => 'Sistem Informasi', 'partner' => 'Unit TI SV UGM', 'team' => 'Tim DeskAssist', 'tags' => ['Laravel', 'Tailwind CSS', 'MySQL']],
        ];

        $palette = [
            'Web App' => [7, 115, 223],
            'Mobile App' => [14, 116, 144],
            'IoT & Smart Campus' => [21, 128, 61],
            'AI & Data Analytics' => [109, 40, 217],
            'Sistem Informasi' => [30, 64, 175],
        ];

        foreach ($itemsData as $index => $row) {
            $slug = Str::slug($row['title']);
            $category = $categories[$row['category']];
            $thumbPath = 'thumbnails/'.$slug.'.png';

            if (! app()->runningUnitTests()) {
                $this->ensurePlaceholderPng($thumbPath, $row['title'], $row['partner'], $palette[$row['category']] ?? [4, 93, 218]);
            }

            $item = Item::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'title' => $row['title'],
                    'summary' => 'Proyek kolaborasi '.$row['team'].' bersama '.$row['partner'].' pada mata kuliah PAD.',
                    'description' => $row['title'].' merupakan hasil karya mahasiswa Program Studi D4 TRPL Sekolah Vokasi UGM ('.$row['team'].') yang dikembangkan bersama mitra '.$row['partner'].'. Aplikasi ini dirancang dengan pendekatan human-in-the-loop, pengujian otomatis, serta arsitektur modular Laravel 12.',
                    'partner_name' => $row['partner'],
                    'academic_year' => $index % 3 === 0 ? '2025/2026' : '2026/2027',
                    'team_name' => $row['team'],
                    'repository_url' => 'https://github.com/Hudaws/PPWL-UAS',
                    'thumbnail' => $thumbPath,
                    'is_published' => true,
                ]
            );

            $tagIds = collect($row['tags'])->map(fn (string $name) => $tags[$name]->id)->all();
            $item->tags()->sync($tagIds);

            if ($item->images()->count() === 0) {
                for ($g = 1; $g <= 2; $g++) {
                    $galleryPath = 'gallery/'.$slug.'-'.$g.'.png';
                    if (! app()->runningUnitTests()) {
                        $this->ensurePlaceholderPng($galleryPath, $row['title'].' - Galeri '.$g, $row['team'], $palette[$row['category']] ?? [4, 93, 218]);
                    }
                    ItemImage::create([
                        'item_id' => $item->id,
                        'image_path' => $galleryPath,
                        'caption' => $g === 1 ? 'Tampilan utama '.$row['title'] : 'Alur fitur & dashboard '.$row['title'],
                    ]);
                }
            }
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::insert([
                [
                    'name' => 'Rani Kusuma',
                    'email' => 'rani.kusuma@mail.ugm.ac.id',
                    'subject' => 'Pertanyaan Kolaborasi Mitra PAD',
                    'message' => 'Halo tim SIPAD, kami dari komunitas UMKM Jogja tertarik mengajukan studi kasus untuk semester depan.',
                    'is_read' => false,
                    'read_at' => null,
                    'created_at' => now()->subHours(5),
                    'updated_at' => now()->subHours(5),
                ],
                [
                    'name' => 'Bagus Wijaya',
                    'email' => 'bagus@digitalsolusindo.id',
                    'subject' => 'Akses Demo Katalog Proyek',
                    'message' => 'Mohon informasi lebih lanjut mengenai proyek Smart Campus Energy Monitor untuk demo industri.',
                    'is_read' => false,
                    'read_at' => null,
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ],
                [
                    'name' => 'Dina Maharani',
                    'email' => 'dina.m@mail.ugm.ac.id',
                    'subject' => 'Pengajuan Pembaruan Data Tim',
                    'message' => 'Nama tim kami sudah berubah dari Tim Beta menjadi Tim ArsipDigital.',
                    'is_read' => true,
                    'read_at' => now()->subHour(),
                    'created_at' => now()->subDay(),
                    'updated_at' => now()->subHour(),
                ],
            ]);
        }

        Cache::forget(Category::CACHE_KEY);
    }

    /**
     * Generate a clean PNG placeholder image on the public disk if missing.
     *
     * @param  array{0: int, 1: int, 2: int}  $rgb
     */
    private function ensurePlaceholderPng(string $path, string $title, string $subtitle, array $rgb): void
    {
        if (Storage::disk('public')->exists($path) || ! function_exists('imagecreatetruecolor')) {
            return;
        }

        $width = 800;
        $height = 480;
        $img = imagecreatetruecolor($width, $height);
        $bg = imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]);
        $accent = imagecolorallocate($img, min(255, $rgb[0] + 45), min(255, $rgb[1] + 45), min(255, $rgb[2] + 45));
        $white = imagecolorallocate($img, 255, 255, 255);
        $soft = imagecolorallocate($img, 219, 234, 254);

        imagefilledrectangle($img, 0, 0, $width, $height, $bg);
        imagefilledellipse($img, 700, 90, 260, 260, $accent);
        imagefilledellipse($img, 90, 420, 220, 220, $accent);

        imagestring($img, 4, 48, 52, 'SIPAD - KATALOG PROYEK PAD', $soft);
        $wrappedTitle = wordwrap($title, 38, "\n");
        $lines = explode("\n", $wrappedTitle);
        $y = 180;
        foreach (array_slice($lines, 0, 3) as $line) {
            imagestring($img, 5, 48, $y, $line, $white);
            $y += 32;
        }
        imagestring($img, 4, 48, $y + 20, 'Mitra: '.$subtitle, $soft);

        ob_start();
        imagepng($img);
        $png = (string) ob_get_clean();
        imagedestroy($img);

        Storage::disk('public')->put($path, $png);
    }
}
