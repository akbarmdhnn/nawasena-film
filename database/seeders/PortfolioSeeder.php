<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Prewedding Rina & Dimas', 'photo', 'prewedding-package', true],
            ['Wedding Sarah & Bayu', 'photo', 'wedding-photography', true],
            ['Portrait Keluarga Santoso', 'photo', 'portrait-session', false],
            ['Cinematic Wedding Anya & Rio', 'video', 'wedding-cinematic', true],
            ['Seminar Nasional Teknologi', 'video', 'event-coverage-video', false],
            ['Wedding Full Coverage Dewi & Arif', 'combo', 'wedding-photo-video', true],
        ];

        foreach ($items as $i => [$title, $cat, $slug, $featured]) {
            Portfolio::updateOrCreate(['title' => $title], [
                'category'    => $cat,
                'image_path'  => null, // fallback ke gambar placeholder; admin bisa upload via CRUD
                'description' => 'Contoh hasil karya studio kami: '.$title.'.',
                'package_id'  => Package::where('slug', $slug)->value('id'),
                'is_featured' => $featured,
                'sort_order'  => $i + 1,
            ]);
        }
    }
}