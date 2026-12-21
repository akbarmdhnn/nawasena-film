<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            ['Portrait Session', 'photo', 750000, 2, 'Sesi foto portrait/keluarga di studio atau outdoor.',
                ['1 fotografer', '30 foto edit', 'Semua file mentah', 'Pengiriman 3 hari']],
            ['Prewedding Package', 'photo', 2500000, 4, 'Foto prewedding dengan 2 lokasi pilihan.',
                ['1 fotografer + 1 asisten', '2 lokasi', '60 foto edit', 'Album 20 halaman']],
            ['Wedding Photography', 'photo', 4500000, 8, 'Dokumentasi foto akad & resepsi.',
                ['2 fotografer', '150 foto edit', 'Album magnetik 30 halaman', 'Semua file mentah']],
            ['Birthday & Event Video', 'video', 1800000, 3, 'Video highlight acara ulang tahun & gathering.',
                ['1 videografer', 'Highlight 2–3 menit', 'Musik berlisensi', 'Pengiriman 5 hari']],
            ['Event Coverage Video', 'video', 3000000, 4, 'Liputan video acara perusahaan/seminar.',
                ['1 videografer', 'Full coverage', 'Highlight 3–5 menit', 'Resolusi 4K']],
            ['Wedding Cinematic', 'video', 7500000, 10, 'Video sinematik pernikahan dengan drone.',
                ['2 videografer', 'Drone shot', 'Cinematic 5–8 menit', 'Full documentary']],
            ['Wedding Photo + Video', 'combo', 10000000, 10, 'Paket lengkap foto dan video pernikahan.',
                ['2 fotografer + 2 videografer', '200 foto edit', 'Cinematic + Full video', 'Album premium + flashdisk']],
        ];

        foreach ($packages as $i => [$name, $cat, $price, $hours, $desc, $features]) {
            Package::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name, 'category' => $cat, 'price' => $price,
                'duration_hours' => $hours, 'description' => $desc,
                'features' => $features, 'is_active' => true, 'sort_order' => $i + 1,
            ]);
        }
    }
}