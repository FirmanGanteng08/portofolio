<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            [
                'title'            => 'E-Commerce Marketplace',
                'description'      => 'Platform marketplace full-stack dengan fitur multi-vendor, payment gateway, dan real-time chat.',
                'long_description' => 'Platform marketplace lengkap dibangun dengan Laravel 11. Fitur meliputi multi-vendor management, integrasi Midtrans payment gateway, real-time chat menggunakan WebSocket, sistem review dan rating, serta admin dashboard yang komprehensif.',
                'image'            => null,
                'tech_stack'       => ['Laravel', 'MySQL', 'JavaScript', 'WebSocket', 'Midtrans'],
                'demo_url'         => 'https://demo.example.com',
                'github_url'       => 'https://github.com/firman/marketplace',
                'category'         => 'web',
                'is_featured'      => true,
                'sort_order'       => 1,
            ],
            [
                'title'            => 'Portfolio Website',
                'description'      => 'Website portofolio personal dengan animasi 3D Three.js, parallax scrolling, dan admin dashboard.',
                'long_description' => 'Website portofolio modern dibangun dengan Laravel dan CSS murni. Menampilkan hero section dengan animasi partikel 3D Three.js, efek parallax saat scrolling, skill bars animasi, project showcase dengan 3D card hover effect, dan formulir kontak yang responsif.',
                'image'            => null,
                'tech_stack'       => ['Laravel', 'Three.js', 'CSS', 'JavaScript', 'MySQL'],
                'demo_url'         => null,
                'github_url'       => 'https://github.com/firman/portfolio',
                'category'         => 'web',
                'is_featured'      => true,
                'sort_order'       => 2,
            ],
            [
                'title'            => 'Sistem Informasi Sekolah',
                'description'      => 'Aplikasi manajemen sekolah dengan fitur absensi, nilai, dan laporan akademik.',
                'long_description' => 'Sistem informasi sekolah lengkap yang mencakup manajemen siswa, guru, dan mata pelajaran. Fitur utama meliputi absensi digital dengan QR Code, pengelolaan nilai, pembuatan laporan akademik otomatis, dan notifikasi orang tua via WhatsApp.',
                'image'            => null,
                'tech_stack'       => ['Laravel', 'MySQL', 'Bootstrap', 'jQuery', 'DomPDF'],
                'demo_url'         => null,
                'github_url'       => 'https://github.com/firman/school-app',
                'category'         => 'web',
                'is_featured'      => false,
                'sort_order'       => 3,
            ],
            [
                'title'            => 'REST API Social Media',
                'description'      => 'Backend API untuk aplikasi media sosial dengan autentikasi JWT, feed algorithm, dan notifikasi push.',
                'long_description' => 'RESTful API yang dibangun dengan Laravel Sanctum untuk aplikasi sosial media. Implementasi JWT authentication, algoritma feed berbasis machine learning sederhana, notifikasi push via Firebase, sistem follow/unfollow, dan feed infinite scroll.',
                'image'            => null,
                'tech_stack'       => ['Laravel', 'MySQL', 'JWT', 'Firebase', 'Redis'],
                'demo_url'         => 'https://api.example.com/docs',
                'github_url'       => 'https://github.com/firman/social-api',
                'category'         => 'web',
                'is_featured'      => true,
                'sort_order'       => 4,
            ],
            [
                'title'            => 'Python Data Scraper',
                'description'      => 'Tool scraping data web otomatis dengan Python, Scrapy, dan dashboard visualisasi data.',
                'long_description' => 'Web scraper otomatis yang dibangun dengan Python dan Scrapy. Mampu mengekstrak data dari berbagai website, menyimpan ke database PostgreSQL, dan menampilkan visualisasi data interaktif dengan Matplotlib dan Plotly.',
                'image'            => null,
                'tech_stack'       => ['Python', 'Scrapy', 'PostgreSQL', 'Plotly', 'FastAPI'],
                'demo_url'         => null,
                'github_url'       => 'https://github.com/firman/data-scraper',
                'category'         => 'other',
                'is_featured'      => false,
                'sort_order'       => 5,
            ],
            [
                'title'            => 'Mobile App Kasir',
                'description'      => 'Aplikasi Point of Sale (POS) berbasis web yang responsive untuk usaha kecil menengah.',
                'long_description' => 'Aplikasi kasir berbasis web yang dapat digunakan di perangkat mobile. Fitur mencakup manajemen produk dan kategori, pembuatan transaksi, cetak struk thermal, laporan penjualan harian/bulanan, dan multi-kasir support.',
                'image'            => null,
                'tech_stack'       => ['Laravel', 'Vue.js', 'MySQL', 'ThermalPrint', 'PWA'],
                'demo_url'         => 'https://kasir.example.com',
                'github_url'       => 'https://github.com/firman/pos-app',
                'category'         => 'web',
                'is_featured'      => false,
                'sort_order'       => 6,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(['title' => $project['title']], $project);
        }
    }
}
