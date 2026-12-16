<?php

namespace Database\Seeders;

use App\Models\Developer;
use Illuminate\Database\Seeder;

class DeveloperSeeder extends Seeder
{
    public function run(): void
    {
        $developers = [
            [
                'name' => 'Ibnu Yazid Syach',
                'nim' => '2450081022',
                'role' => 'Backend & Database',
                'jobdesk' => 'Merancang struktur database, relasi tabel, dan logika pengelolaan data.',
                'photo' => 'images/team/ibnu.jpg',
            ],
            [
                'name' => 'Agung Cahya Iskanda',
                'nim' => '2450081029',
                'role' => 'Project Manager & Fullstack',
                'jobdesk' => 'Mengkoordinasi pengembangan sistem RUPIA dan integrasi fitur utama.',
                'photo' => 'images/team/agung.jpg',
            ],
            [
                'name' => 'Reza Rismawan',
                'nim' => '2450081028',
                'role' => 'Frontend & UI/UX',
                'jobdesk' => 'Menyusun tampilan antarmuka responsif dan pengalaman pengguna.',
                'photo' => 'images/team/reza.jpg',
            ],
            [
                'name' => 'Irham Fariz Maulana',
                'nim' => '2450081003',
                'role' => 'Backend & Transaksi',
                'jobdesk' => 'Mengembangkan pengelolaan pemasukan, pengeluaran, dan laporan.',
                'photo' => 'images/team/irham.jpg',
            ],
            [
                'name' => 'Hilmi Nazwal Abror',
                'nim' => '245008100',
                'role' => 'System Analyst & QA',
                'jobdesk' => 'Menyusun dokumentasi sistem, alur fitur, dan pengujian aplikasi.',
                'photo' => 'images/team/hilmi.jpg',
            ],
        ];

        foreach ($developers as $developer) {
            Developer::updateOrCreate(
                ['name' => $developer['name']],
                $developer
            );
        }
    }
}