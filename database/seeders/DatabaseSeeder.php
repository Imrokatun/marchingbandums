<?php

namespace Database\Seeders;

use App\Models\category;
use App\Models\divisi;
use App\Models\peserta;
use App\Models\rate;
use App\Models\skor;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Hash;
use Illuminate\Database\Seeder;

use function Symfony\Component\String\b;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Admin 1',
            'email' => 'admin1@gmail.com',
            'password' => bcrypt('admin123'),
        ]);

        // Seed Divisi table
        $divisions = ['Percussion', 'Brass', 'Color Guard'];
        foreach ($divisions as $divisi) {
            Divisi::create(['nama' => $divisi]);
        }

        // Seed Category table
        $categories = [
            'Timing',
            'Showmanship',
            'Daya Tangkap',
            'Komunikasi',
            'Musikalisasi',
            'Breathing',
            'Solfage',
            'Bibir & Gigi',
            'Postur',
            'Body Languange',
            'Ekspresi'
        ];
        foreach ($categories as $category) {
            Category::create(['nama' => $category]);
        }

        // Seed Rate table
        $rates = array(
            ['divisi_id' => 1, 'category_id' => 1, 'order' => 1],
            ['divisi_id' => 1, 'category_id' => 2, 'order' => 2],
            ['divisi_id' => 1, 'category_id' => 3, 'order' => 3],
            ['divisi_id' => 1, 'category_id' => 4, 'order' => 4],
            ['divisi_id' => 1, 'category_id' => 5, 'order' => 5],
            ['divisi_id' => 2, 'category_id' => 6, 'order' => 1],
            ['divisi_id' => 2, 'category_id' => 7, 'order' => 2],
            ['divisi_id' => 2, 'category_id' => 8, 'order' => 3],
            ['divisi_id' => 2, 'category_id' => 9, 'order' => 4],
            ['divisi_id' => 2, 'category_id' => 2, 'order' => 5],
            ['divisi_id' => 3, 'category_id' => 1, 'order' => 1],
            ['divisi_id' => 3, 'category_id' => 9, 'order' => 2],
            ['divisi_id' => 3, 'category_id' => 10, 'order' => 3],
            ['divisi_id' => 3, 'category_id' => 2, 'order' => 4],
            ['divisi_id' => 3, 'category_id' => 11, 'order' => 5],
        );
        foreach ($rates as $rate) {
            rate::create($rate);
        }

        // Seed Rate table
        $pesertas = [];
        for ($i = 1; $i <= 50; $i++) {
            $pesertas[] = [
                'nama' => "Peserta $i",
                'nim' => "L20021" . str_pad($i, 5, '0', STR_PAD_LEFT),
                'prodi' => ['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Teknik Elektro'][($i - 1) % 4],
                'nohp' => "08123" . rand(10000000, 99999999),
                'email' => "email$i@email.com",
                'pengalaman' => rand(0, 5),
                'alat' => ['Brass', 'Trumpet', 'Pits', 'Biola', 'Drum'][($i - 1) % 5],
                'tinggi_badan' => rand(150, 200),
                'alamat' => "Jl. Raya, No. 123, RT 01 RW 01, Kelurahan, Kecamatan, Kota, Provinsi",
                'jenis_kelamin' => ['Laki-laki', 'Perempuan'][($i - 1) % 2],
                'profil_image' => "profile_image/profil1.png",
                'screenshot_ig' => "screenshot_ig/screenshot.png",
                'screenshot_tiktok' => "screenshot_tiktok/screenshot.png",
                'Tahun' => '2025'
            ];
        }
        foreach ($pesertas as $peserta) {
            peserta::create($peserta);
        }

        // Seed Skor
        $skors = [];
        for ($i = 1; $i <= 50; $i++) {
            for ($j = 1; $j <= 15; $j++) {
                $skors[] = ["peserta_id" => $i, "rate_id" => $j, "skor" => rand(0, 100)];
            }
        }
        foreach ($skors as $skor) {
            skor::create($skor);
        }
    }
}
