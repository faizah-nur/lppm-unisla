<?php

namespace Database\Seeders;

use App\Models\HeroSlider;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    public function run(): void
    {
        // Data Hero Slider
        HeroSlider::create([
            'tagline' => 'RISET & INOVASI ISLAMI',
            'title' => 'Mengintegrasikan Pengetahuan, Menginspirasi Peradaban.',
            'description' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat Universitas Islam Lamongan berkomitmen untuk menghasilkan riset berdampak tinggi yang menjunjung nilai-nilai keislaman dan keberlanjutan.',
            // 'image' => null,
            'btn_text' => 'Jelajahi Riset',
            'btn_link' => '#',
            'order' => 1,
            'is_active' => true,
        ]);
    }
}
