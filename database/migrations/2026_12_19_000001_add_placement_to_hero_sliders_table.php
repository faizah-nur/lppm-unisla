<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('hero_sliders')) {
            Schema::table('hero_sliders', function (Blueprint $table) {
                if (! Schema::hasColumn('hero_sliders', 'placement')) {
                    $table->string('placement', 32)->default('home')->after('id')->index();
                }
            });

            // Pastikan seluruh slider lama tetap berada di penempatan Beranda
            DB::table('hero_sliders')
                ->whereNull('placement')
                ->orWhere('placement', '')
                ->update(['placement' => 'home']);

            // Tambahkan data awal Hero Profil sesuai tampilan bawaan jika belum ada
            $hasProfileHero = DB::table('hero_sliders')
                ->where('placement', 'profile')
                ->exists();

            if (! $hasProfileHero) {
                DB::table('hero_sliders')->insert([
                    'placement' => 'profile',
                    'tagline' => 'Tentang Kami',
                    'title' => 'Profil litbangpemas',
                    'description' => 'Mengenal lebih dekat Lembaga Penelitian dan Pengabdian kepada Masyarakat Universitas Islam Lamongan.',
                    'image' => null,
                    'btn_text' => 'Visi & Misi',
                    'btn_link' => '#visi-misi',
                    'order' => 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('hero_sliders') && Schema::hasColumn('hero_sliders', 'placement')) {
            DB::table('hero_sliders')->where('placement', 'profile')->delete();

            Schema::table('hero_sliders', function (Blueprint $table) {
                $table->dropColumn('placement');
            });
        }
    }
};
